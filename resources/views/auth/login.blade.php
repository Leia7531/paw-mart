<x-layout>
    <x-breadcrumb :breadcrumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'Login', 'url' => route('login')]]" />

    <div class="customer-login">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 mx-auto">
                    <div class="account_form" data-aos="fade-up" data-aos-delay="0">
                        <h3>Login to Your Account</h3>
                        <form action="{{ route('login.post') }}" method="POST">
                            @csrf
                            <div class="default-form-box">
                                <label>Email Address<span>*</span></label>
                                <input type="email" name="email" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="text-danger text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="default-form-box">
                                <label>Password<span>*</span></label>
                                <input type="password" name="password" required>
                                @error('password')
                                    <div class="text-danger text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-md btn-pink">Login</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
