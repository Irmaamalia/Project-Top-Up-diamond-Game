<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Halaman Login</title>
  <style>

body {
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
    background: url('{{ asset('image/loginimage.jpg') }}') no-repeat center center fixed;
    background-size: cover;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}
  
  /* Kotak login transparan */
.login-box {
    background: rgba(0, 0, 50, 0.6);
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 0 20px rgba(0,0,100,0.5);
    color: #fff;
    width: 300px;
    text-align: center;
}
  
.login-box h2 {
    margin-bottom: 30px;
}
  
.user-box {
    position: relative;
    margin-bottom: 30px;
}
  
.user-box input {
    width: 100%;
    padding: 10px;
    background: none;
    border: none;
    border-bottom: 2px solid #2196F3;
    color: white;
    font-size: 16px;
}
  
.user-box label {
    position: absolute;
    left: 0;
    top: 10px;
    color: #bbb;
    font-size: 14px;
    pointer-events: none;
    transition: 0.3s ease;
}
  
.user-box input:focus ~ label,
  .user-box input:valid ~ label {
    top: -20px;
    font-size: 12px;
    color: #2196F3;
}
  
button {
    background-color: #2196F3;
    color: white;
    border: none;
    padding: 10px 25px;
    font-size: 16px;
    border-radius: 5px;
    cursor: pointer;
}
  
button:hover {
    background-color: #0d8bf2;
}
  
.register-link {
    margin-top: 20px;
    font-size: 14px;
}
  
.register-link a {
    color: #90caf9;
    text-decoration: none;
}
  
.register-link a:hover {
    text-decoration: underline;
}
.back-button {
    position: absolute;
    top: 20px;
    left: 20px;
    background-color: #2196F3;
    color: white;
    padding: 10px 15px;
    text-decoration: none;
    border-radius: 5px;
    font-size: 14px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.3);
}

.back-button:hover {
    background-color: #0d8bf2;
}

  
  </style>

</head>
<body>
  <a href="/" class="back-button">← Kembali</a>
  <div class="login-box">
    <h2>LOGIN</h2>
    @if($errors->any())
      <div class="alert alert-danger">
        <ul>
          @foreach ($errors->all() as $item)
            <li>{{ $item }}</li>
          @endforeach
        </ul>
      </div>
    @endif
    <form method="POST" action="{{ route('login') }}">

      @csrf
      <div class="user-box">
        <input type="text" value="{{ old('email') }}" name="email" required>
        <label>Email</label>
      </div>
      <div class="user-box">
        <input type="password" name="password" required>
        <label>Password</label>
      </div>
      <button type="submit">Login</button>
      
    </form>
  </div>
</body>
</html>
