@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endsection

@section('header-right')
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="header-right-link" style="background:none; border:none;">
        logout
    </button>
</form>

@endsection

@section('content')
<div class="admin-container">
<h1 class="admin-title">Admin</h1>

<div class="admin-search">
    <form method="GET" action="{{ route('admin.index') }}">

        <input type="text" name="keyword"
            value="{{ $filters['keyword'] ?? '' }}"
            placeholder="名前やメールアドレスを入力してください">

        <select name="gender">
            <option value="">性別</option>
            <option value="1" {{ ($filters['gender'] ?? '') == '1' ? 'selected' : '' }}>男性</option>
            <option value="2" {{ ($filters['gender'] ?? '') == '2' ? 'selected' : '' }}>女性</option>
            <option value="3" {{ ($filters['gender'] ?? '') == '3' ? 'selected' : '' }}>その他</option>
        </select>


        <select name="type" class="form-select">
            <option value="">お問い合わせの種類</option>
                @foreach($categories as $category)
                <option value="{{ $category->id }}"
                {{ isset($filters['type']) && $filters['type'] == $category->id ? 'selected' : '' }}>
                {{ $category->content }}
                </option>
                @endforeach
        </select>


        <input type="date" name="date" value="{{ $filters['date'] ?? '' }}">

        <button type="submit" class="search-btn">検索</button>
        <a href="{{ route('admin.index') }}" class="reset-btn">リセット</a>
    </form>
</div>


<div class="admin-header-row">
    <div class="admin-export-left">
        <a href="{{ route('admin.export', $filters ?? []) }}" class="export-btn">
    エクスポート
</a>

    </div>

    <div class="admin-pagination-right">
        {{ $contacts->links() }}
    </div>
</div>

<div class="admin-card">
    <table class="admin-table">
        <tr>
            <th>お名前</th>
            <th>性別</th>
            <th>メールアドレス</th>
            <th>お問い合わせの種類</th>
            <th></th>
        </tr>

        @foreach ($contacts as $contact)
        <tr>
            <td>{{ $contact->last_name }} {{ $contact->first_name }}</td>
            <td>{{ $contact->gender == 1 ? '男性' : ($contact->gender == 2 ? '女性' : 'その他') }}</td>
            <td>{{ $contact->email}}</td>
            <td>{{ $contact->category->content }}</td>
            <td><button class="detail-btn"data-id="{{ $contact->id }}">詳細</button></td>
        </tr>
        @endforeach

    </table>

</div>
</div>
<div id="detail-modal" class="modal">
    <div class="modal-content">
        <button class="modal-close">×</button>

        <h1 class="modal-title">問い合わせ詳細</h1>

        <table class="modal-table">
            <tr><th>お名前</th><td id="m-name"></td></tr>
            <tr><th>性別</th><td id="m-gender"></td></tr>
            <tr><th>メールアドレス</th><td id="m-email"></td></tr>
            <tr><th>電話番号</th><td id="m-tel"></td></tr>
            <tr><th>住所</th><td id="m-address"></td></tr>
            <tr><th>建物名</th><td id="m-building"></td></tr>
            <tr><th>お問い合わせの種類</th><td id="m-type"></td></tr>
            <tr><th>お問い合わせ内容</th><td id="m-detail"></td></tr>
        </table>

        <button id="delete-btn" class="modal-delete-btn">削除</button>
    </div>
</div>

<script>
document.querySelectorAll('.detail-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        const id = this.dataset.id;

        fetch(`/admin/api/${id}`)
            .then(res => res.json())
            .then(data => {
                document.getElementById('m-name').textContent = data.last_name + data.first_name;
                document.getElementById('m-gender').textContent = data.gender;
                document.getElementById('m-email').textContent = data.email;
                document.getElementById('m-tel').textContent = data.tel;
                document.getElementById('m-address').textContent = data.address;
                document.getElementById('m-building').textContent = data.building;
                document.getElementById('m-type').textContent = data.type;
                document.getElementById('m-detail').textContent = data.detail;

                document.getElementById('delete-btn').dataset.id = id;

                document.getElementById('detail-modal').classList.add('active');
            });
    });
});

document.querySelector('.modal-close').addEventListener('click', () => {
    document.getElementById('detail-modal').classList.remove('active');
});

document.getElementById('delete-btn').addEventListener('click', function () {
    const id = this.dataset.id;

    if (!confirm("本当に削除しますか？")) return;

    fetch(`/admin/delete/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert("削除しました。");
            location.reload();
        }
    });
});
</script>

<script src="{{ asset('js/admin.js') }}"></script>

@endsection