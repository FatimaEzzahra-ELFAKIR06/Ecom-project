<div>
    <!-- He who is contented is rich. - Laozi -->
    <h2 style="text-align: center">Register Form</h2>
    <form action="{{route('registerpost')}}" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Full Name" required><br><br>
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <input type="password" name="password_confirm" placeholder="Confirm Password" required><br><br>
        <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="{{route('login')}}">Login here</a></p>
</div>

