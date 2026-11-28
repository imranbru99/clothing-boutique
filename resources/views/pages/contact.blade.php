@extends('layouts.app')
@section('title', 'Contact Threadhaven')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Call (503) 555-0411, WhatsApp, or send a note — Portland, OR crews are ready.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (503) 555-0411</p>
                <p><strong>Email:</strong> hello@threadhaven.example</p>
                <p><strong>Address:</strong> 1124 NW Glisan Street, Suite 2, Portland, OR 97209</p>
                <p><strong>Hours:</strong> Tue–Sat 10am–7pm · Sun 11am–5pm · styling by appointment</p>
            </div>
        </div>
        <div>
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif
            <form class="stack" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div>
                    <label>Name</label>
                    <input name="name" value="{{ old('name') }}" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input name="phone" value="{{ old('phone') }}">
                </div>
                <div>
                    <label>Subject</label>
                    <input name="subject" value="{{ old('subject') }}">
                </div>
                <div>
                    <label>Message</label>
                    <textarea name="message" rows="5" required>{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-primary" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection
