<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Category;


class AdminController extends Controller
{

    public function index(Request $request)
{
    $query = Contact::query();

    if ($request->filled('keyword')) {
        $keyword = $request->keyword;

        $query->where(function ($q) use ($keyword) {
            $q->where('last_name', 'like', "%{$keyword}%")
                ->orWhere('first_name', 'like', "%{$keyword}%")
                ->orWhereRaw("CONCAT(last_name, first_name) LIKE ?", ["%{$keyword}%"])
                ->orWhere('email', 'like', "%{$keyword}%");
        });
    }

    if ($request->filled('gender')) {
        $query->where('gender', $request->gender);
    }

    if ($request->filled('type')) {
        $query->where('category_id', $request->type);
    }

    if ($request->filled('date')) {
        $query->whereDate('created_at', $request->date);
    }

    $contacts = $query->paginate(7);

    $contacts->appends($request->all());

    $categories = Category::all();

    return view('admin.index', [
    'contacts' => $contacts,
    'filters' => $request->all(),
    'categories' => $categories,
]);

}

    public function login(Request $request)
{

     $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ],[
        'email.required' => 'メールアドレスを入力してください',
        'email.email' => 'メールアドレスはメール形式で入力してください',
        'password.required' => 'パスワードを入力してください',
    ]);

    if (!auth()->attempt([
    'email' => $request->email,
    'password' => $request->password
    ])) {
        return back()->withErrors([
            'email' => 'ログイン情報が登録されていません'
        ])->withInput();
}

    return redirect()->route('admin.index');
}

    public function showLoginForm()
    {
    return view('auth.login');
    }



    public function apiShow($id)
    {
        $contact = Contact::findOrFail($id);

        return response()->json([
        'last_name'   => $contact->last_name,
        'first_name'  => $contact->first_name,
        'gender'      => $contact->gender == 1 ? '男性' : ($contact->gender == 2 ? '女性' : 'その他'),
        'email'       => $contact->email,
        'tel'         => $contact->tel,
        'address'     => $contact->address,
        'building'    => $contact->building,
        'type'        => $contact->category->name,
        'detail'      => $contact->detail,
    ]);
    }

    public function destroy($id)
    {
    $contact = Contact::find($id);

    if (!$contact) {
        return response()->json(['success' => false, 'message' => 'Not found'], 404);
        }

    $contact->delete();

    return response()->json(['success' => true]);
    }

    public function export(Request $request)
{
    $query = Contact::query();

    if ($request->filled('keyword')) {
        $keyword = $request->keyword;
        $query->where(function ($q) use ($keyword) {
            $q->where('last_name', 'like', "%{$keyword}%")
                ->orWhere('first_name', 'like', "%{$keyword}%")
                ->orWhereRaw("CONCAT(last_name, first_name) LIKE ?", ["%{$keyword}%"])
                ->orWhere('email', 'like', "%{$keyword}%");
        });
    }

    if ($request->filled('gender')) {
        $query->where('gender', $request->gender);
    }

    if ($request->filled('type')) {
        $query->where('category_id', $request->type);
    }

    if ($request->filled('date')) {
        $query->whereDate('created_at', $request->date);
    }

    $contacts = $query->get();

    $csvData = "お名前,性別,メールアドレス,電話番号,住所,建物名,お問い合わせ種類,お問い合わせ内容\n";

    foreach ($contacts as $contact) {
        $csvData .=
            $contact->last_name . " " . $contact->first_name . "," .
            ($contact->gender == 1 ? '男性' : ($contact->gender == 2 ? '女性' : 'その他')) . "," .
            $contact->email . "," .
            $contact->tel . "," .
            $contact->address . "," .
            $contact->building . "," .
            $contact->category->content . "," .
            str_replace(["\n", "\r"], "", $contact->detail) . 
            "\n";
    }

    return response()->streamDownload(function () use ($csvData) {
        echo $csvData;
    }, 'contacts.csv');
}

}
