{{-- Expects: $training (optional, locks the course) or $courseOptions (id => title) for a course picker. --}}
<form action="{{ route('trainings.enquire') }}" method="POST" class="tr-enquiry-form" id="enquiry-form" novalidate>
    @csrf
    <input type="text" name="website" class="d-none" tabindex="-1" autocomplete="off" aria-hidden="true">

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="enq-name">Full name <span class="text-danger">*</span></label>
            <input type="text" id="enq-name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', auth('customer')->user()->name ?? '') }}" required autocomplete="name">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="enq-phone">Phone / WhatsApp <span class="text-danger">*</span></label>
            <input type="tel" id="enq-phone" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" required autocomplete="tel">
            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="enq-email">Email <span class="text-danger">*</span></label>
            <input type="email" id="enq-email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', auth('customer')->user()->email ?? '') }}" required autocomplete="email">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="enq-mode">Preferred mode</label>
            <select id="enq-mode" name="preferred_mode" class="form-select @error('preferred_mode') is-invalid @enderror">
                <option value="">No preference</option>
                @foreach (\App\Models\Training::MODES as $value => $label)
                    <option value="{{ $value }}" {{ old('preferred_mode', isset($training) ? $training->mode : '') === $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            @error('preferred_mode') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        @isset($training)
            <input type="hidden" name="training_id" value="{{ $training->id }}">
        @else
            <div class="col-12">
                <label class="form-label" for="enq-course">Course you're interested in</label>
                <select id="enq-course" name="training_id" class="form-select @error('training_id') is-invalid @enderror">
                    <option value="">Not sure yet – please advise me</option>
                    @foreach ($courseOptions as $id => $title)
                        <option value="{{ $id }}" {{ (string) old('training_id') === (string) $id ? 'selected' : '' }}>{{ $title }}</option>
                    @endforeach
                </select>
                @error('training_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        @endisset

        <div class="col-12">
            <label class="form-label" for="enq-message">Message</label>
            <textarea id="enq-message" name="message" rows="3" class="form-control @error('message') is-invalid @enderror" placeholder="Your experience, preferred batch timing, questions…">{{ old('message') }}</textarea>
            @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-brand px-4">
                <i class="fa-solid fa-paper-plane me-2"></i>Send Enquiry
            </button>
        </div>
    </div>
</form>

@if ($errors->any())
    @push('scripts')
        <script>document.getElementById('enquiry-form').scrollIntoView({ block: 'center' });</script>
    @endpush
@endif
