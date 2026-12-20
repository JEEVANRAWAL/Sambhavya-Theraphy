@extends('layout.main')
@section('title', 'Questionnaire')
@section('robots', 'noindex, follow')
@push('css')
  <link rel="stylesheet" href="{{ asset('web/css/funnel-slideStyle.css') }}">
@endpush

@section('content')
  @php
    $questionCount = count($questionaries ?? []);
    $firstPct = $questionCount > 0 ? round(100 / $questionCount) : 0;
  @endphp

  <div class="fh-root">
    <div class="fh-header">
      <div class="fh-logo">
        {{ !empty($questionnaire_info) && $questionnaire_info->title != null ? $questionnaire_info->title : 'Sambhavya Questionaire' }}
      </div>
    </div>

    @if ($questionCount > 0)
      <div class="fh-progress-wrap">
        <div class="fh-progress-label" id="fh-prog-label">
          Question 1 of {{ $questionCount }}
        </div>
        <div class="fh-progress-bar">
          <div class="fh-progress-fill" id="fh-prog-fill" style="width: {{ $firstPct }}%"></div>
        </div>
      </div>

      <div class="fh-card" id="fh-card">

        @foreach ($questionaries as $key => $questionarie)
          @php
            $isMulti = $questionarie->type === 'multi';
          @endphp
          <div class="fh-slide {{ $key == 0 ? 'active' : '' }}" id="slide-{{ $key }}"
            data-question="{{ $questionarie->title }}" data-type="{{ $questionarie->type }}">

            <div class="fh-q-label">{{ $questionarie->label }}</div>
            <div class="fh-q-title">{{ $questionarie->title }}</div>
            <div class="fh-q-sub">{{ $questionarie->sub }}</div>

            @if (isset($questionarie->options) && count($questionarie->options) > 0)
              @if ($isMulti)
                <div class="fh-multi-grid">
                  @foreach ($questionarie->options as $option)
                    <div class="fh-option-multi" onclick="toggleMulti(this, {{ $key }})">
                      {{ $option['text'] }}
                    </div>
                  @endforeach
                </div>
              @else
                <div class="fh-options">
                  @foreach ($questionarie->options as $option)
                    <div class="fh-option" onclick="selectOption(this, {{ $key }})">
                      {{ $option['text'] }}
                      <div class="fh-check"></div>
                    </div>
                  @endforeach
                </div>
              @endif
            @else
              <div class="fh-options">
                <div class="fh-option">
                  No options available
                  <div class="fh-check"></div>
                </div>
              </div>
            @endif

          </div>
        @endforeach

        <!-- Contact info slide -->
        <div class="fh-slide" id="slide-{{ $questionCount }}">
          <div class="fh-q-label">Almost there</div>
          <div class="fh-q-title">Tell us a little about yourself</div>
          <div class="fh-q-sub">
            We'll use this to connect you with your therapist.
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
              <div class="fh-field-hint">We'll only contact you to confirm your booking</div>
              <div class="fh-field-error">Please enter a valid phone number</div>
            </div>
            <div class="fh-field-group">
              <label class="fh-field-label">City / Address</label>
              <input class="fh-field-input" id="field-address" type="text" placeholder="e.g. Kathmandu, Nepal"
                autocomplete="address-level2" />
              <div class="fh-field-hint">Helps us suggest therapists in your timezone</div>
            </div>
            <div class="fh-privacy-note">
              <span class="fh-privacy-icon">🔒</span>
              Your information is encrypted and never shared with third parties.
              It's only used to match and contact you with a licensed therapist.
            </div>
            <div class="fh-submit-error" id="fh-submit-error" role="alert" hidden></div>
          </div>
        </div>

        <!-- Final screen -->
        <div class="fh-slide" id="slide-final">
          <div class="fh-final">
            <div class="fh-final-icon">🎉</div>
            <h2>You're all set, <span id="user-first-name">friend</span>!</h2>
            <p>
              Based on your answers, we're ready to match you with a licensed
              therapist. You'll be contacted within a few hours.
            </p>
            <a class="fh-final-btn" href="{{ route('home.index') }}">Home</a>
            {{-- <div class="fh-trust">
              <div class="fh-trust-item">⭐ 30,000+ therapists</div>
              <div class="fh-trust-item">🌍 Available worldwide</div>
              <div class="fh-trust-item">💬 Message 24/7</div>
            </div> --}}
          </div>
        </div>

      </div>
    @else
      <div class="fh-loading">
        <h4>No questions found</h2>
      </div>
    @endif

    <div class="fh-nav" id="fh-nav">
      <button class="fh-btn-back" id="btn-back" onclick="goBack()" disabled>← Back</button>
      <div class="fh-dots" id="fh-dots"></div>
      <button class="fh-btn-next" id="btn-next" onclick="goNext()" disabled>Continue →</button>
    </div>

  </div>
@endsection

@push('js')
  <script>
    const TOTAL = {{ $questionCount }};
    const INFO_SLIDE = TOTAL;

    let current = 0;
    let isSubmitting = false;
    let selections = new Array(TOTAL).fill(null);

    // Auto-detect multi-select slides from data-type attribute
    const MULTI_SLIDES = new Set(
      [...document.querySelectorAll('.fh-slide[data-type="multi"]')]
      .map(el => parseInt(el.id.replace('slide-', '')))
      .filter(n => !isNaN(n))
    );

    // Build progress dots
    const dotsEl = document.getElementById("fh-dots");
    for (let i = 0; i < TOTAL; i++) {
      const d = document.createElement("div");
      d.className = "fh-dot" + (i === 0 ? " active" : "");
      d.id = "dot-" + i;
      dotsEl.appendChild(d);
    }

    function selectOption(el, slide) {
      el.parentElement
        .querySelectorAll(".fh-option")
        .forEach(o => o.classList.remove("selected"));
      el.classList.add("selected");
      selections[slide] = el.textContent.trim();
      document.getElementById("btn-next").disabled = false;
    }

    function toggleMulti(el, slide) {
      el.classList.toggle("selected");
      const selectedEls = el.parentElement.querySelectorAll(".fh-option-multi.selected");
      document.getElementById("btn-next").disabled = selectedEls.length === 0;
      selections[slide] = selectedEls.length > 0 ?
        Array.from(selectedEls, o => o.textContent.trim()) :
        null;
    }

    function validateInfo() {
      const fname = document.getElementById("field-fname");
      const lname = document.getElementById("field-lname");
      const email = document.getElementById("field-email");
      const phone = document.getElementById("field-phone");
      const emailOk = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim());
      const phoneOk = phone.value.trim().length >= 6;
      document.getElementById("btn-next").disabled = isSubmitting || !(fname.value.trim() && lname.value.trim() && emailOk && phoneOk);
    }

    function collectFormData() {
      const fname = document.getElementById("field-fname").value.trim();
      const lname = document.getElementById("field-lname").value.trim();

      const report = [];
      for (let i = 0; i < TOTAL; i++) {
        const slideEl = document.getElementById("slide-" + i);
        if (!slideEl) continue;
        report.push({
          question: slideEl.dataset.question || "Question " + (i + 1),
          answer: selections[i] ?? null,
        });
      }

      return {
        name: fname + " " + lname,
        email: document.getElementById("field-email").value.trim(),
        phone: document.getElementById("field-phone").value.trim(),
        address: document.getElementById("field-address").value.trim(),
        report,
      };
    }

    function showSubmitError(message) {
      const errorEl = document.getElementById("fh-submit-error");
      errorEl.textContent = message;
      errorEl.hidden = !message;
    }

    function setSubmitting(submitting) {
      isSubmitting = submitting;
      document.getElementById("btn-next").textContent = submitting ? "Submitting..." : "Submit →";
      document.getElementById("btn-back").disabled = submitting;
      validateInfo();
    }

    async function submitInfo() {
      if (isSubmitting) return;

      const fname = document.getElementById("field-fname");
      const lname = document.getElementById("field-lname");
      const email = document.getElementById("field-email");
      const phone = document.getElementById("field-phone");

      [fname, lname].forEach(f => f.classList.toggle("error", !f.value.trim()));
      const emailOk = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim());
      email.classList.toggle("error", !emailOk);
      phone.classList.toggle("error", phone.value.trim().length < 6);

      if (!fname.value.trim() || !lname.value.trim() || !emailOk || phone.value.trim().length < 6)
        return;

      const payload = collectFormData();
      payload.booking_type = localStorage.getItem('type');

      showSubmitError("");
      setSubmitting(true);

      try {
        const response = await fetch("{{ route('web.booking.store') }}", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
          },
          body: JSON.stringify(payload),
        });

        if (response.status === 422) {
          const { errors } = await response.json();
          email.classList.toggle("error", "email" in errors);
          phone.classList.toggle("error", "phone" in errors);
          showSubmitError(Object.values(errors).flat().join(" "));
          return;
        }

        if (response.status === 419) {
          showSubmitError("This page has expired. Please refresh it and try again.");
          return;
        }

        if (!response.ok) throw new Error("Booking failed with status " + response.status);

        showComplete(fname.value.trim());
      } catch (err) {
        console.error("Submission error:", err);
        showSubmitError("Sorry, we couldn't submit your details. Please check your connection and try again.");
      } finally {
        setSubmitting(false);
      }
    }

    function showComplete(firstName) {
      document.getElementById("user-first-name").textContent = firstName;
      document.getElementById("slide-" + INFO_SLIDE).className = "fh-slide";
      document.getElementById("slide-final").className = "fh-slide active";
      document.getElementById("fh-nav").style.display = "none";
      document.getElementById("fh-prog-label").textContent = "Complete!";
      document.getElementById("fh-prog-fill").style.width = "100%";
    }

    function updateUI() {
      const isInfo = current === INFO_SLIDE;
      const isComplete = current > INFO_SLIDE;

      const pct = isInfo || isComplete ? 100 : ((current + 1) / TOTAL) * 100;
      document.getElementById("fh-prog-label").textContent = isComplete ?
        "Complete!" :
        isInfo ?
        "Almost there!" :
        "Question " + (current + 1) + " of " + TOTAL;
      document.getElementById("fh-prog-fill").style.width = pct + "%";

      for (let i = 0; i < TOTAL; i++) {
        const d = document.getElementById("dot-" + i);
        if (d) d.className = "fh-dot" + (i === current ? " active" : "");
      }

      const nav = document.getElementById("fh-nav");
      if (isComplete) {
        nav.style.display = "none";
        return;
      }
      nav.style.display = "flex";

      document.getElementById("btn-back").disabled = current === 0;

      const nextBtn = document.getElementById("btn-next");
      if (isInfo) {
        nextBtn.textContent = "Submit →";
        nextBtn.onclick = submitInfo;
        validateInfo();
      } else {
        nextBtn.textContent = "Continue →";
        nextBtn.onclick = goNext;
        if (MULTI_SLIDES.has(current)) {
          const slide = document.getElementById("slide-" + current);
          nextBtn.disabled = !slide?.querySelector(".fh-option-multi.selected");
        } else {
          nextBtn.disabled = selections[current] === null;
        }
      }
    }

    function goNext() {
      document.getElementById("slide-" + current).className = "fh-slide";
      current++;
      document.getElementById("slide-" + current).className = "fh-slide active";
      updateUI();
    }

    function goBack() {
      if (current === 0) return;
      document.getElementById("slide-" + current).className = "fh-slide";
      current--;
      document.getElementById("slide-" + current).className = "fh-slide back active";
      updateUI();
    }

    function restart() {
      document.getElementById("slide-final").className = "fh-slide";
      selections = new Array(TOTAL).fill(null);
      current = 0;
      document.querySelectorAll(".fh-option, .fh-option-multi")
        .forEach(o => o.classList.remove("selected"));
      ["field-fname", "field-lname", "field-email", "field-phone", "field-address"]
      .forEach(id => {
        const el = document.getElementById(id);
        if (el) {
          el.value = "";
          el.classList.remove("error");
        }
      });
      document.getElementById("slide-0").className = "fh-slide active";
      document.getElementById("fh-nav").style.display = "flex";
      updateUI();
    }

    updateUI();
  </script>
@endpush
