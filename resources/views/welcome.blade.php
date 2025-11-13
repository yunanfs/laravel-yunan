<h1>Hello World</h1>

<a href="{{route('feature')}}">Click saya untuk berpindah halaman fitur</a>

<p>Data User</p>
<ul>
    @foreach($users as $user)
        <li>
            <a href="{{ route('user.show', ['id' => $user->id]) }}"></a>
            {{ $user->name }} - {{ $user->email }}
        </li>

    @endforeach
</ul>
