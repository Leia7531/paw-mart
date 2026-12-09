<!-- filepath: c:\my_first\resources\views\posts\contact-us.blade.php -->
<x-layout>
    <main class="py-3 px-5 mx-auto max-w-screen-lg">
        <x-breadcrumb :breadcrumbs="[
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Contact Us', 'url' => route('contact-us')],
        ]" />

        <div class="contact-section">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="contact-form section-top-gap-0" data-aos="fade-up" data-aos-delay="200">
                            <h3>Get In Touch</h3>
                            @if (session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif
                            <form id="contact-form" action="{{ route('contact.send') }}" method="post">
                                @csrf
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="default-form-box mb-20">
                                            <label for="contact-name">Name</label>
                                            <input name="name" type="text" id="contact-name" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="default-form-box mb-20">
                                            <label for="contact-email">Email</label>
                                            <input name="email" type="email" id="contact-email" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="default-form-box mb-20">
                                            <label for="contact-subject">Subject</label>
                                            <input name="subject" type="text" id="contact-subject" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="default-form-box mb-20">
                                            <label for="contact-message">Your Message</label>
                                            <textarea name="message" id="contact-message" cols="30" rows="10" required></textarea>
                                        </div>
                                    </div>
                                    <div class="checkout_btn">
                                        <button type="submit" class="btn btn-md btn-pink">Send</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</x-layout>
