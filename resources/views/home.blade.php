<!-- <h1>Welcome to Laravel 12!</h1> -->

<x-message-banner msg="User login successful!" class="success"/>
<x-message-banner msg="User signup successfully!" class="success"/>


<br/>
<br/>
<br/>

<x-message-banner msg="Password not correct please try again " class="error"/>

<h2>Home page</h2>

<!--  -->

<style>
    .success{
        background-color:lightgreen;
        color:green;
        padding:3px 10px;
        border-radius: 5px;
        display :inline-block;
        margin: 10px;
    }
    .error{
        background-color:lightcoral;
        color:red;  
        padding:3px 10px;
        border-radius: 5px;
        display :inline-block;
        margin: 10px;
    }
    </style>
        
    