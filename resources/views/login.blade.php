<div>
    <!-- Knowing is not enough; we must apply. Being willing is not enough; we must do. - Leonardo da Vinci -->

    <h1>Login Page</h1>
    <form action="login" method="post">
        @csrf
        <input type="text" name="username" placeholder="Enter username">
        <br><br>
        <input type="password" name="password" placeholder="Enter password"> 
        <br><br>     
        <button type="submit">Login</button>
    </form>
</div>


