<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Contact;
use App\Models\Category;

class ContactController extends Controller
{
    public function index()
    {
        $categories = Category::all();

        return view('index', [
        'categories' => $categories
    ]);
    }

    public function confirm(ContactRequest $request)
{
    $contact = $request->only([
        'last_name',
        'first_name',
        'gender',
        'email',
        'tel1',
        'tel2',
        'tel3',
        'address',
        'building',
        'type',
        'content'
    ]);

    if ($request->input('action') === 'back'){
        return redirect()->route('index')->withInput();
    }

    $contact['tel'] = $contact['tel1'] . $contact['tel2'] . $contact['tel3'];

    $contact['name'] = $contact['last_name'] . ' ' . $contact['first_name'];

    $genderMap = [
        '1' => '男性',
        '2' => '女性',
        '3' => 'その他',
    ];
    $contact['gender_label'] = $genderMap[$contact['gender']] ?? '';

    $category = Category::find($contact['type']);
    $contact['category_name'] = Category::find($contact['type'])->content;

    return view('confirm', compact('contact'));
}


    public function store(ContactRequest $request)
{
    if ($request->input('action') === 'back'){
        return redirect()->route('index')->withInput();
    }
    $name = $request->last_name . ' ' . $request->first_name;
    $tel = $request->tel1 . $request->tel2 . $request->tel3;

    $contact = [
        'last_name' => $request->last_name,
        'first_name' => $request->first_name,
        'name' => $name,
        'gender' => $request->gender,
        'email' => $request->email,
        'tel' => $tel,
        'address' => $request->address,
        'building' => $request->building,
        'category_id' => $request->type,
        'detail' => $request->content,
    ];

    Contact::create($contact);

    return redirect()->route('thanks');
}

    public function category()
    {
    return $this->belongsTo(Category::class, 'type');
    }



    public function thanks()
    {
        return view('thanks');
    }

    public function redirectIndex()
    {
        return redirect()->route('index');
    }


}
