<div>
    <!-- Order your soul. Reduce your wants. - Augustine -->

    <h2 style="align-items: center">Login Form</h2>

<form action="{{route('loginpost')}}" method="POST">
    @csrf
    <label for="em"> Please Enter your email : </label>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <label for="pas"> Please Enter your password : </label>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <label for="priv"> Privilage </label>
    <input type="radio" value="ad" name="privilage" checked>Admin
    <input type="radio" value="us" name="privilage">User
    <button type="submit">Login</button>
</form>
<p>Don't have an account? <a href="{{route('register')}}">Register here</a></p>
</div>
