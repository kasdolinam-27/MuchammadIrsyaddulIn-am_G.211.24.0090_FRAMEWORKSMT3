<!DOCTYPE html>
<html>
<head>
    <title>Aplikasi Perpustakaan</title>
</head>
<body>
    <h1>Silahkan Login</h1>

    {{-- Tampilkan error jika ada --}}
    @error('loginError')
        <div style="color: red;">
            {{ $message }}
        </div>
    @enderror

    {{-- Form akan POST ke route dengan URL 'login' (yaitu LoginController@authenticate) --}}
    <form action="{{ url('login') }}" method="post" accept-charset="utf-8"> 
        @csrf {{-- Penting untuk keamanan Laravel --}}
        
        <label for="username">Username: </label>
        <input type="text" name="username" value="" size="20" required/>
        <br/>
        <label for="password">Password: </label>
        <input type="password" name="password" value="" size="20" required/>
        <br/>
        <input type="submit" name="btn_simpan" value="Login" />
    </form>
</body>
</html>