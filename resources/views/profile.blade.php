<h2>
    @if(session('username'))
    <h2>Welcome to login page, {{ session('username') }}!</h2>
        @else
        <h2>Session not found. Please login first.</h2>
        @endif

        <br/>
        <br/>
        <br/>
        <a href="/home">Go to home page</a>

    <form action="/logout" method="post">
        @csrf

        <br/>
        <br/>
        <br/>
        <a href="/home">Go to home page</a>
        <br/>
        <button type="submit">Logout</button>
    </form>
</h2>
