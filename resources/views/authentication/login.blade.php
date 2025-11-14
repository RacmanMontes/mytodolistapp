<x-layout>
    <div class="grid-bg"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div id="particles-js"></div>

   
    <form id="corn" class="porm" method="POST" action="{{ route('login') }}">
        @csrf
        <h3>Login</h3>

        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required />
        <input type="password" name="password" placeholder="Password" required />

        <div class="form-options">
            <label class="remember">
                <input type="checkbox" name="remember"><span>Remember?</span>
            </label>
            <a class="forgot">Forgot Password?</a>
        </div>

        <button class="login" type="submit">Login</button>

        <p class="signup">Don't have an account? <a href="{{ route('register') }}">Sign Up</a></p>
        
        @if ($errors->any())
                    <div class="alert alert-danger mt-3 p-2 small mx-auto text-center" style="text-align: center; ">

                       
                            @foreach ($errors->all() as $error)
                                {{ $error }}
                            @endforeach
                       
                    </div>
         @endif
    </form>
</x-layout>
