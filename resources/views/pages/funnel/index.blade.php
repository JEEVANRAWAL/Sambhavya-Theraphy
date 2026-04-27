@extends('layout.main')
@push('css')
  <link rel="stylesheet" href="{{ asset('web/css/funnel-slideStyle.css') }}">
@endpush
@section('content')
  <div class="fh-root">
    <div class="fh-header">
      <div class="fh-logo">Sambhavya<span>Questionaire</span></div>
    </div>

    <div class="fh-progress-wrap">
      <div class="fh-progress-label" id="fh-prog-label">
        Question 1 of 8
      </div>
      <div class="fh-progress-bar">
        <div class="fh-progress-fill" id="fh-prog-fill" style="width: 12.5%"></div>
      </div>
    </div>

    <div class="fh-card" id="fh-card">
      <!-- Slide 0 -->
      <div class="fh-slide active" id="slide-0">
        <div class="fh-q-label">Getting started</div>
        <div class="fh-q-title">Why are you looking for help today?</div>
        <div class="fh-q-sub">
          Select the option that best describes your situation.
        </div>
        <div class="fh-options">
          <div class="fh-option" onclick="selectOption(this, 0)">
            I'm struggling with depression or low mood
            <div class="fh-check"></div>
          </div>
          <div class="fh-option" onclick="selectOption(this, 0)">
            I'm dealing with anxiety or stress
            <div class="fh-check"></div>
          </div>
          <div class="fh-option" onclick="selectOption(this, 0)">
            I'm having relationship difficulties
            <div class="fh-check"></div>
          </div>
          <div class="fh-option" onclick="selectOption(this, 0)">
            I want to improve my overall wellbeing
            <div class="fh-check"></div>
          </div>
          <div class="fh-option" onclick="selectOption(this, 0)">
            Something else
            <div class="fh-check"></div>
          </div>
        </div>
      </div>

      <!-- Slide 1 -->
      <div class="fh-slide" id="slide-1">
        <div class="fh-q-label">Your background</div>
        <div class="fh-q-title">Have you been in therapy before?</div>
        <div class="fh-q-sub">
          This helps us set the right expectations for your sessions.
        </div>
        <div class="fh-options">
          <div class="fh-option" onclick="selectOption(this, 1)">
            Yes, and it was helpful
            <div class="fh-check"></div>
          </div>
          <div class="fh-option" onclick="selectOption(this, 1)">
            Yes, but I want a different experience
            <div class="fh-check"></div>
          </div>
          <div class="fh-option" onclick="selectOption(this, 1)">
            No, this is my first time
            <div class="fh-check"></div>
          </div>
          <div class="fh-option" onclick="selectOption(this, 1)">
            I'm not sure what I'm looking for
            <div class="fh-check"></div>
          </div>
        </div>
      </div>

      <!-- Slide 2 -->
      <div class="fh-slide" id="slide-2">
        <div class="fh-q-label">Your preferences</div>
        <div class="fh-q-title">What type of therapist do you prefer?</div>
        <div class="fh-q-sub">You can always change this later.</div>
        <div class="fh-options">
          <div class="fh-option" onclick="selectOption(this, 2)">
            No preference
            <div class="fh-check"></div>
          </div>
          <div class="fh-option" onclick="selectOption(this, 2)">
            I prefer a female therapist
            <div class="fh-check"></div>
          </div>
          <div class="fh-option" onclick="selectOption(this, 2)">
            I prefer a male therapist
            <div class="fh-check"></div>
          </div>
          <div class="fh-option" onclick="selectOption(this, 2)">
            I prefer a non-binary therapist
            <div class="fh-check"></div>
          </div>
        </div>
      </div>

      <!-- Slide 3 (multi) -->
      <div class="fh-slide" id="slide-3">
        <div class="fh-q-label">Areas of focus</div>
        <div class="fh-q-title">What topics would you like to explore?</div>
        <div class="fh-q-sub">Select all that apply.</div>
        <div class="fh-multi-grid">
          <div class="fh-option-multi" onclick="toggleMulti(this, 3)">
            Anxiety
          </div>
          <div class="fh-option-multi" onclick="toggleMulti(this, 3)">
            Sleep issues
          </div>
          <div class="fh-option-multi" onclick="toggleMulti(this, 3)">
            Anger management
          </div>
          <div class="fh-option-multi" onclick="toggleMulti(this, 3)">
            Relationships
          </div>
          <div class="fh-option-multi" onclick="toggleMulti(this, 3)">
            Self-esteem
          </div>
          <div class="fh-option-multi" onclick="toggleMulti(this, 3)">
            Trauma
          </div>
          <div class="fh-option-multi" onclick="toggleMulti(this, 3)">
            Family issues
          </div>
          <div class="fh-option-multi" onclick="toggleMulti(this, 3)">
            Other
          </div>
        </div>
      </div>

      <!-- Slide 4 -->
      <div class="fh-slide" id="slide-4">
        <div class="fh-q-label">Your schedule</div>
        <div class="fh-q-title">
          How would you prefer to meet with your therapist?
        </div>
        <div class="fh-q-sub">All options are available on any device.</div>
        <div class="fh-options">
          <div class="fh-option" onclick="selectOption(this, 4)">
            Text & messaging anytime
            <div class="fh-check"></div>
          </div>
          <div class="fh-option" onclick="selectOption(this, 4)">
            Live phone sessions
            <div class="fh-check"></div>
          </div>
          <div class="fh-option" onclick="selectOption(this, 4)">
            Live video sessions
            <div class="fh-check"></div>
          </div>
          <div class="fh-option" onclick="selectOption(this, 4)">
            A mix of all of the above
            <div class="fh-check"></div>
          </div>
        </div>
      </div>

      <!-- Slide 5 (multi) -->
      <div class="fh-slide" id="slide-5">
        <div class="fh-q-label">Availability</div>
        <div class="fh-q-title">
          When are you usually available for sessions?
        </div>
        <div class="fh-q-sub">Choose your preferred time windows.</div>
        <div class="fh-multi-grid">
          <div class="fh-option-multi" onclick="toggleMulti(this, 5)">
            Early morning
          </div>
          <div class="fh-option-multi" onclick="toggleMulti(this, 5)">
            Morning
          </div>
          <div class="fh-option-multi" onclick="toggleMulti(this, 5)">
            Afternoon
          </div>
          <div class="fh-option-multi" onclick="toggleMulti(this, 5)">
            Evening
          </div>
          <div class="fh-option-multi" onclick="toggleMulti(this, 5)">
            Late night
          </div>
          <div class="fh-option-multi" onclick="toggleMulti(this, 5)">
            Weekends only
          </div>
        </div>
      </div>

      <!-- Slide 6 -->
      <div class="fh-slide" id="slide-6">
        <div class="fh-q-label">About you</div>
        <div class="fh-q-title">How would you describe yourself?</div>
        <div class="fh-q-sub">
          This helps us match you with someone who understands your life
          experience.
        </div>
        <div class="fh-options">
          <div class="fh-option" onclick="selectOption(this, 6)">
            Student
            <div class="fh-check"></div>
          </div>
          <div class="fh-option" onclick="selectOption(this, 6)">
            Working professional
            <div class="fh-check"></div>
          </div>
          <div class="fh-option" onclick="selectOption(this, 6)">
            Parent or caregiver
            <div class="fh-check"></div>
          </div>
          <div class="fh-option" onclick="selectOption(this, 6)">
            Prefer not to say
            <div class="fh-check"></div>
          </div>
        </div>
      </div>

      <!-- Slide 7 -->
      <div class="fh-slide" id="slide-7">
        <div class="fh-q-label">Final step</div>
        <div class="fh-q-title">
          How urgent is getting support for you right now?
        </div>
        <div class="fh-q-sub">We'll prioritize your match accordingly.</div>
        <div class="fh-options">
          <div class="fh-option" onclick="selectOption(this, 7)">
            I need help as soon as possible
            <div class="fh-check"></div>
          </div>
          <div class="fh-option" onclick="selectOption(this, 7)">
            Within the next few weeks
            <div class="fh-check"></div>
          </div>
          <div class="fh-option" onclick="selectOption(this, 7)">
            I'm just exploring options
            <div class="fh-check"></div>
          </div>
        </div>
      </div>

      <!-- Slide 8 — Contact info -->
      <div class="fh-slide" id="slide-8">
        <div class="fh-q-label">Almost there</div>
        <div class="fh-q-title">Tell us a little about yourself</div>
        <div class="fh-q-sub">
          We'll use this to set up your account and connect you with your
          therapist.
        </div>

        <div class="fh-form">
          <div class="fh-field-row">
            <div class="fh-field-group">
              <label class="fh-field-label">First name <span>*</span></label>
              <input class="fh-field-input" id="field-fname" type="text" placeholder="e.g. Aarav"
                autocomplete="given-name" oninput="validateInfo()" />
              <div class="fh-field-error">Please enter your first name</div>
            </div>
            <div class="fh-field-group">
              <label class="fh-field-label">Last name <span>*</span></label>
              <input class="fh-field-input" id="field-lname" type="text" placeholder="e.g. Sharma"
                autocomplete="family-name" oninput="validateInfo()" />
              <div class="fh-field-error">Please enter your last name</div>
            </div>
          </div>

          <div class="fh-field-group">
            <label class="fh-field-label">Email address <span>*</span></label>
            <input class="fh-field-input" id="field-email" type="email" placeholder="you@example.com"
              autocomplete="email" oninput="validateInfo()" />
            <div class="fh-field-error">Please enter a valid email</div>
          </div>

          <div class="fh-field-group">
            <label class="fh-field-label">Phone number <span>*</span></label>
            <input class="fh-field-input" id="field-phone" type="tel" placeholder="+977 98XXXXXXXX"
              autocomplete="tel" oninput="validateInfo()" />
            <div class="fh-field-hint">
              We'll only contact you to confirm your booking
            </div>
            <div class="fh-field-error">
              Please enter a valid phone number
            </div>
          </div>

          <div class="fh-field-group">
            <label class="fh-field-label">City / Address</label>
            <input class="fh-field-input" id="field-address" type="text" placeholder="e.g. Kathmandu, Nepal"
              autocomplete="address-level2" />
            <div class="fh-field-hint">
              Helps us suggest therapists in your timezone
            </div>
          </div>

          <div class="fh-privacy-note">
            <span class="fh-privacy-icon">🔒</span>
            Your information is encrypted and never shared with third
            parties. It's only used to match and contact you with a licensed
            therapist.
          </div>
        </div>
      </div>

      <!-- Final -->
      <div class="fh-slide" id="slide-final">
        <div class="fh-final">
          <div class="fh-final-icon">🎉</div>
          <h2>You're all set, <span id="user-first-name">friend</span>!</h2>
          <p>
            Based on your answers, we're ready to match you with a licensed
            therapist. Check your email — your match details will arrive
            shortly.
          </p>
          <button class="fh-final-btn" onclick="restart()">
            Start over
          </button>
          <div class="fh-trust">
            <div class="fh-trust-item">⭐ 30,000+ therapists</div>
            <div class="fh-trust-item">🌍 Available worldwide</div>
            <div class="fh-trust-item">💬 Message 24/7</div>
          </div>
        </div>
      </div>
    </div>

    <div class="fh-nav" id="fh-nav">
      <button class="fh-btn-back" id="btn-back" onclick="goBack()" disabled>
        ← Back
      </button>
      <div class="fh-dots" id="fh-dots"></div>
      <button class="fh-btn-next" id="btn-next" onclick="goNext()" disabled>
        Continue →
      </button>
    </div>
  </div>
@endsection
@push('js')
  <script src="{{ asset('web/js/funnel-slideJavaScript.js') }}"></script>
@endpush
