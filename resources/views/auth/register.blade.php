<x-layout>
    <x-breadcrumb :breadcrumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'Register', 'url' => route('register')]]" />

    <div class="customer-login">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 mx-auto">
                    <div class="account_form" data-aos="fade-up" data-aos-delay="0">
                        <h3>Create a New Account</h3>
                        <form action="{{ route('register.post') }}" method="POST">
                            @csrf
                            @method('POST')
                            <div class="default-form-box">
                                <label>Full Name<span>*</span></label>
                                <input type="text" required name="name" value="{{ old('name') }}">
                                @error('name')
                                    <div class="text-danger text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="default-form-box">
                                <label>Email Address<span>*</span></label>
                                <input type="email" required name="email" value="{{ old('email') }}">
                                @error('email')
                                    <div class="text-danger text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="default-form-box">
                                <label>Phone Number<span>*</span></label>
                                +961/<input type="text" required name="phone_nb" value="{{ old('phone_nb') }}">
                                @error('phone_nb')
                                    <div class="text-danger text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="default-form-box">
                                <label>Password<span>*</span></label>
                                <input type="password" required name="password">
                                @error('password')
                                    <div class="text-danger text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="default-form-box">
                                <label>Confirm Password<span>*</span></label>
                                <input type="password" required name="password_confirmation">
                            </div>
                            <button type="submit" class="btn btn-md btn-pink">Register</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
