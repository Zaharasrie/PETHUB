@extends('layouts.main.app')

@section('title', "$app_name | Login")

<style>
.login-wrapper{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.login-card{
    width:100%;
    max-width:750px;
    background:white;
    border-radius:30px;
    padding:50px;
    box-shadow:0 15px 40px rgba(0,0,0,.15);
}

.login-title{
    font-size:40px;
    font-weight:bold;
}

.orange{
    color:#ff6b00;
}

.account-type{
    display:flex;
    border:2px solid #ff6b00;
    border-radius:15px;
    overflow:hidden;
    margin-bottom:30px;
}

.account-option{
    cursor:pointer;
    transition:.3s;
}

.account-type .active{
    background:#ff6b00;
    color:white;
}

.account-type div{
    flex:1;
    text-align:center;
    padding:15px;
    font-weight:600;
}

.btn-login{
    background:#ff6b00;
    border:none;
    color:white;
    font-weight:bold;
    padding:15px;
    border-radius:12px;
}

.btn-login:hover{
    background:#e65c00;
}
</style>

@section('content')

<div class="container login-wrapper">

    <div class="login-card">

        <img class="img-fluid d-block mx-auto"
             src="{{ asset('img/auth/1.svg') }}"
             width="220">

        <h2 class="text-center font-weight-bold mt-4">
            Welcome to <span class="orange">PetHub!</span>
        </h2>

        <p class="text-center text-muted mb-4">
            An online platform for Pet lovers
        </p>

        <h5 class="text-center mb-3">
            Select Account Type
        </h5>

        <div class="account-type">

    <div class="account-option active"
         id="customerBtn">
        <i class="fas fa-user"></i>
        Customer
    </div>

    <div class="account-option"
         id="adminBtn">
        <i class="fas fa-shield-alt"></i>
        Admin
    </div>

</div>

        @include('layouts.includes.alert')

       <form action="{{ route('auth.attemptLogin') }}" method="POST">
    @csrf

    <input type="hidden"
           name="account_type"
           id="account_type"
           value="buyer">

            <div class="form-group">
                <label>Email</label>

                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">
                            <i class="ni ni-email-83"></i>
                        </span>
                    </div>

                    <input class="form-control"
                           type="email"
                           name="email"
                           placeholder="Enter your email"
                           required>
                </div>
            </div>

            <div class="form-group">
                <label>Password</label>

                <div class="input-group">
                    <div class="input-group-prepend"
                         id="password">
                        <span class="input-group-text">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>

                    <input class="form-control"
                           type="password"
                           name="password"
                           id="password_field"
                           placeholder="Enter your password"
                           required>
                </div>
            </div>

            <div class="text-right mb-4">
                <a href="{{ route('password.request') }}"
                   class="text-warning">
                    Forgot Password?
                </a>
            </div>

            <button type="submit"
                    class="btn btn-login btn-block">
                Login
            </button>

            <hr>

            <div class="text-center">
                Don't have an account?
                <a href="{{ route('auth.register') }}"
                   class="font-weight-bold text-warning">
                    Sign Up
                </a>
            </div>

        </form>

    </div>

</div>

@endsection

@section('script')
    <script>
        // document.addEventListener('DOMContentLoaded', function() {
        //     if (handleApplicationDisplay() == "browser") {
        //         location.href = window.location.origin + "/install";
        //         return;
        //     }

        //     function handleApplicationDisplay() {
        //         const isStandalone = window.matchMedia(
        //             "(display-mode: standalone)"
        //         ).matches;
        //         if (document.referrer.startsWith("android-app://")) {
        //             return "twa";
        //         } else if (navigator.standalone || isStandalone) {
        //             return "standalone";
        //         }
        //         return "browser";
        //         // if the user didnt install the app, always redirect to the root_url/install
        //         // browser
        //     }
        // })

       const password_field = document.getElementById('password_field');

document.getElementById('password').addEventListener('click', function() {

    if(password_field.type === 'password')
    {
        password_field.type = 'text';
    }
    else
    {
        password_field.type = 'password';
    }

});

const customerBtn = document.getElementById('customerBtn');
const adminBtn = document.getElementById('adminBtn');
const accountType = document.getElementById('account_type');

customerBtn.addEventListener('click', function(){

    customerBtn.classList.add('active');
    adminBtn.classList.remove('active');

    accountType.value = 'buyer';
});

adminBtn.addEventListener('click', function(){

    adminBtn.classList.add('active');
    customerBtn.classList.remove('active');

    accountType.value = 'admin';
});
    </script>
@endsection
