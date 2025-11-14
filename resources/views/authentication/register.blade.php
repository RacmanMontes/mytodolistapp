<x-layout>
    <div class="grid-bg"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div id="particles-js"></div>

    <form class="porm" method="POST" action="{{ route('register') }}">
        @csrf
        <h3>Create account?</h3>

        <input type="text" name="name" placeholder="Username" value="{{ old('name') }}" required>
        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="password_confirmation" placeholder="Confirm password" required>

       <div class="terms">
    <input type="checkbox" name="terms" id="terms" required>I agree to the <a href="#">Terms and Conditions</a>   
</div>


        <button type="submit" class="register mt-4">Register</button>

        @if ($errors->any())
            <div class="alert alert-danger mt-3 p-2 small mx-auto text-center" style="text-align: center;">
                @foreach ($errors->all() as $error)
                    {{ $error }}
                @endforeach
            </div>
        @endif

        <!-- Have an account? Login -->
        <p class="mt-4 text-center text-sm text-gray-200">
            Already have an account?
            <a href="{{ route('login') }}" class="underline">Login</a>
        </p>
    </form>
</x-layout>
