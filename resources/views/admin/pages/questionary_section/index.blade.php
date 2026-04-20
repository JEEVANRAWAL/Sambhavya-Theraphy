@extends('admin.layout.admin-layout')
@push('css')
    <style>
        :root {
        --bg: #0f1117;
        --bg2: #161820;
        --bg3: #1e2028;
        --bg4: #252730;
        --border: rgba(255, 255, 255, 0.07);
        --border2: rgba(255, 255, 255, 0.12);
        --accent: #4ade9a;
        --accent2: #22c76e;
        --accent-bg: rgba(74, 222, 154, 0.08);
        --accent-border: rgba(74, 222, 154, 0.25);
        --text: #f0f0ee;
        --text2: #9a9ca8;
        --text3: #5e6070;
        --danger: #f87171;
        --danger-bg: rgba(248, 113, 113, 0.1);
        --warning: #fbbf24;
        --radius: 10px;
        --radius-lg: 14px;
      }
      
        .main {
        flex: 1;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        overflow: hidden;
      }

      .topbar {
        padding: 16px 28px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: var(--bg2);
        position: sticky;
        top: 0;
        z-index: 10;
      }

      .topbar-title {
        font-family: "Syne", sans-serif;
        font-size: 18px;
        font-weight: 700;
        letter-spacing: -0.3px;
      }
      .topbar-sub {
        font-size: 12px;
        color: var(--text3);
        margin-top: 1px;
      }

      .topbar-actions {
        display: flex;
        gap: 10px;
        align-items: center;
      }

      .btn {
        font-family: "DM Sans", sans-serif;
        font-size: 13px;
        font-weight: 500;
        padding: 8px 16px;
        border-radius: var(--radius);
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s;
      }
      .btn-ghost {
        background: transparent;
        color: var(--text2);
        border: 1px solid var(--border2);
      }
      .btn-ghost:hover {
        background: var(--bg3);
        color: var(--text);
      }
      .btn-primary {
        background: var(--accent);
        color: #0f1117;
        font-weight: 600;
      }
      .btn-primary:hover {
        background: var(--accent2);
      }
      .btn-danger {
        background: var(--danger-bg);
        color: var(--danger);
        border: 1px solid rgba(248, 113, 113, 0.2);
      }
      .btn-danger:hover {
        background: rgba(248, 113, 113, 0.18);
      }
      .btn-sm {
        padding: 5px 11px;
        font-size: 12px;
      }

      .content {
        flex: 1;
        display: flex;
        gap: 0;
      }

      /* ── Question List Panel ── */
      .q-list-panel {
        width: 300px;
        flex-shrink: 0;
        border-right: 1px solid var(--border);
        display: flex;
        flex-direction: column;
        background: var(--bg2);
      }

      .panel-head {
        padding: 16px 18px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
      }
      .panel-head-title {
        font-family: "Syne", sans-serif;
        font-size: 13px;
        font-weight: 600;
        color: var(--text2);
        text-transform: uppercase;
        letter-spacing: 0.8px;
      }

      .q-list {
        flex: 1;
        overflow-y: auto;
        padding: 10px 10px;
      }
      .q-list::-webkit-scrollbar {
        width: 4px;
      }
      .q-list::-webkit-scrollbar-track {
        background: transparent;
      }
      .q-list::-webkit-scrollbar-thumb {
        background: var(--bg4);
        border-radius: 99px;
      }

      .q-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 11px 12px;
        border-radius: var(--radius);
        cursor: pointer;
        transition: all 0.15s;
        border: 1px solid transparent;
        margin-bottom: 3px;
        position: relative;
      }
      .q-item:hover {
        background: var(--bg3);
      }
      .q-item.active {
        background: var(--accent-bg);
        border-color: var(--accent-border);
      }

      .q-item-num {
        width: 24px;
        height: 24px;
        border-radius: 6px;
        background: var(--bg4);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 600;
        color: var(--text3);
        flex-shrink: 0;
      }
      .q-item.active .q-item-num {
        background: var(--accent);
        color: #0f1117;
      }

      .q-item-body {
        flex: 1;
        min-width: 0;
      }
      .q-item-title {
        font-size: 13px;
        font-weight: 500;
        color: var(--text);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
      }
      .q-item.active .q-item-title {
        color: var(--accent);
      }
      .q-item-meta {
        font-size: 11px;
        color: var(--text3);
        margin-top: 2px;
      }

      .q-item-drag {
        color: var(--text3);
        font-size: 14px;
        cursor: grab;
        opacity: 0;
        transition: opacity 0.15s;
      }
      .q-item:hover .q-item-drag {
        opacity: 1;
      }

      .q-add-btn {
        margin: 10px;
        padding: 10px;
        border: 1.5px dashed var(--border2);
        border-radius: var(--radius);
        background: transparent;
        color: var(--text3);
        font-family: "DM Sans", sans-serif;
        font-size: 13px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all 0.15s;
      }
      .q-add-btn:hover {
        border-color: var(--accent);
        color: var(--accent);
        background: var(--accent-bg);
      }

      /* ── Editor Panel ── */
      .editor-panel {
        flex: 1;
        padding: 28px 32px;
        overflow-y: auto;
        background: var(--bg);
      }
      .editor-panel::-webkit-scrollbar {
        width: 4px;
      }
      .editor-panel::-webkit-scrollbar-thumb {
        background: var(--bg4);
        border-radius: 99px;
      }

      .editor-section {
        margin-bottom: 28px;
      }

      .field-label {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        color: var(--text3);
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
      }

      .field-input {
        width: 100%;
        background: var(--bg2);
        border: 1px solid var(--border2);
        border-radius: var(--radius);
        padding: 11px 14px;
        font-family: "DM Sans", sans-serif;
        font-size: 14px;
        color: var(--text);
        outline: none;
        transition: border-color 0.15s;
        resize: none;
      }
      .field-input:focus {
        border-color: var(--accent);
      }
      .field-input::placeholder {
        color: var(--text3);
      }

      .field-row {
        display: flex;
        gap: 14px;
      }
      .field-row .field-group {
        flex: 1;
      }
      .field-group {
        display: flex;
        flex-direction: column;
      }

      .type-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
      }

      .type-card {
        padding: 12px 14px;
        border-radius: var(--radius);
        border: 1.5px solid var(--border2);
        background: var(--bg2);
        cursor: pointer;
        transition: all 0.15s;
        display: flex;
        flex-direction: column;
        gap: 6px;
      }
      .type-card:hover {
        border-color: var(--accent);
        background: var(--accent-bg);
      }
      .type-card.selected {
        border-color: var(--accent);
        background: var(--accent-bg);
      }
      .type-card-icon {
        font-size: 18px;
      }
      .type-card-label {
        font-size: 12px;
        font-weight: 500;
        color: var(--text2);
      }
      .type-card.selected .type-card-label {
        color: var(--accent);
      }

      /* Options list */
      .options-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 12px;
      }

      .option-row {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 14px;
        background: var(--bg2);
        border: 1px solid var(--border2);
        border-radius: var(--radius);
        transition: border-color 0.15s;
        animation: fadeSlide 0.2s ease;
      }
      .option-row:hover {
        border-color: var(--border2);
      }

      @keyframes fadeSlide {
        from {
          opacity: 0;
          transform: translateY(-6px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }

      .option-drag {
        color: var(--text3);
        cursor: grab;
        font-size: 14px;
      }
      .option-emoji-btn {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        background: var(--bg3);
        border: 1px solid var(--border2);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 16px;
        flex-shrink: 0;
        transition: background 0.15s;
      }
      .option-emoji-btn:hover {
        background: var(--bg4);
      }

      .option-input {
        flex: 1;
        background: transparent;
        border: none;
        outline: none;
        font-family: "DM Sans", sans-serif;
        font-size: 14px;
        color: var(--text);
      }
      .option-input::placeholder {
        color: var(--text3);
      }

      .option-delete {
        background: none;
        border: none;
        cursor: pointer;
        color: var(--text3);
        font-size: 16px;
        padding: 4px;
        border-radius: 6px;
        transition: all 0.15s;
        display: flex;
        align-items: center;
      }
      .option-delete:hover {
        color: var(--danger);
        background: var(--danger-bg);
      }

      .add-option-btn {
        width: 100%;
        padding: 9px;
        border: 1.5px dashed var(--border2);
        border-radius: var(--radius);
        background: transparent;
        color: var(--text3);
        font-family: "DM Sans", sans-serif;
        font-size: 13px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all 0.15s;
      }
      .add-option-btn:hover {
        border-color: var(--accent);
        color: var(--accent);
        background: var(--accent-bg);
      }

      /* Toggle */
      .toggle-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 16px;
        background: var(--bg2);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        margin-bottom: 8px;
      }
      .toggle-label {
        font-size: 13px;
        font-weight: 500;
      }
      .toggle-sub {
        font-size: 11px;
        color: var(--text3);
        margin-top: 2px;
      }

      .toggle {
        width: 38px;
        height: 22px;
        background: var(--bg4);
        border-radius: 99px;
        position: relative;
        cursor: pointer;
        transition: background 0.2s;
        flex-shrink: 0;
      }
      .toggle.on {
        background: var(--accent);
      }
      .toggle::after {
        content: "";
        position: absolute;
        width: 16px;
        height: 16px;
        background: #fff;
        border-radius: 50%;
        top: 3px;
        left: 3px;
        transition: transform 0.2s;
      }
      .toggle.on::after {
        transform: translateX(16px);
      }

      /* Preview panel */
      .preview-panel {
        width: 320px;
        flex-shrink: 0;
        border-left: 1px solid var(--border);
        display: flex;
        flex-direction: column;
        background: var(--bg2);
      }

      .preview-wrap {
        flex: 1;
        padding: 20px 16px;
        display: flex;
        align-items: flex-start;
        justify-content: center;
        overflow-y: auto;
      }

      .preview-card {
        width: 100%;
        background: #fff;
        border-radius: 16px;
        padding: 24px 22px 20px;
        color: #1a2e25;
      }
      .preview-tag {
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #5c9178;
        margin-bottom: 10px;
      }
      .preview-title {
        font-family: "Syne", sans-serif;
        font-size: 18px;
        font-weight: 700;
        color: #1a2e25;
        line-height: 1.3;
        margin-bottom: 6px;
      }
      .preview-sub {
        font-size: 12px;
        color: #7a8c85;
        margin-bottom: 18px;
      }
      .preview-options {
        display: flex;
        flex-direction: column;
        gap: 7px;
      }

      .preview-option {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border: 1.5px solid #e0ddd8;
        border-radius: 10px;
        font-size: 13px;
        color: #1a2e25;
        background: #faf9f7;
      }
      .preview-option-icon {
        width: 28px;
        height: 28px;
        background: #e8f4ee;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
      }

      .preview-multi-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 7px;
      }
      .preview-multi-item {
        padding: 10px 12px;
        border: 1.5px solid #e0ddd8;
        border-radius: 10px;
        font-size: 12px;
        color: #1a2e25;
        background: #faf9f7;
        display: flex;
        flex-direction: column;
        gap: 5px;
      }
      .preview-multi-icon {
        font-size: 16px;
      }

      /* status bar */
      .status-bar {
        padding: 10px 18px;
        border-top: 1px solid var(--border);
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 11px;
        color: var(--text3);
      }
      .status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--accent);
      }

      /* divider */
      .divider {
        border: none;
        border-top: 1px solid var(--border);
        margin: 0;
      }

      /* tag pill */
      .tag {
        display: inline-flex;
        align-items: center;
        padding: 3px 9px;
        border-radius: 99px;
        font-size: 11px;
        font-weight: 500;
      }
      .tag-green {
        background: var(--accent-bg);
        color: var(--accent);
        border: 1px solid var(--accent-border);
      }
      .tag-gray {
        background: var(--bg4);
        color: var(--text3);
      }

      /* emoji picker mini */
      .emoji-picker {
        display: none;
        position: absolute;
        z-index: 100;
        background: var(--bg3);
        border: 1px solid var(--border2);
        border-radius: var(--radius);
        padding: 10px;
        gap: 6px;
        flex-wrap: wrap;
        width: 200px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
      }
      .emoji-picker.open {
        display: flex;
      }
      .emoji-picker span {
        cursor: pointer;
        font-size: 20px;
        padding: 4px;
        border-radius: 6px;
        transition: background 0.1s;
      }
      .emoji-picker span:hover {
        background: var(--bg4);
      }

      .toast {
        position: fixed;
        bottom: 28px;
        right: 28px;
        background: var(--bg3);
        border: 1px solid var(--border2);
        border-radius: var(--radius);
        padding: 12px 18px;
        font-size: 13px;
        font-weight: 500;
        color: var(--text);
        display: flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
        z-index: 9999;
        transform: translateY(80px);
        opacity: 0;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        pointer-events: none;
      }
      .toast.show {
        transform: translateY(0);
        opacity: 1;
      }
      .toast-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--accent);
        flex-shrink: 0;
      }

      select.field-input {
        appearance: none;
        cursor: pointer;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%235e6070' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        padding-right: 32px;
      }
    </style>
@endpush
@section('body')
<!-- Main -->
    <div class="main">
      <!-- Topbar -->
      <div class="topbar">
        <div>
          <div class="topbar-title">Funnel Builder</div>
          <div class="topbar-sub">Onboarding questionnaire · 8 questions</div>
        </div>
        <div class="topbar-actions">
          <button class="btn btn-ghost" onclick="previewFunnel()">
            👁 Preview
          </button>
          <button
            class="btn btn-ghost btn-sm"
            id="discard-btn"
            onclick="showToast('Changes discarded')"
          >
            Discard
          </button>
          <button
            class="btn btn-primary"
            onclick="showToast('Funnel saved successfully ✓')"
          >
            Save Changes
          </button>
        </div>
      </div>

      <div class="content">
        <!-- Question List -->
        <div class="q-list-panel">
          <div class="panel-head">
            <span class="panel-head-title">Questions</span>
            <span class="tag tag-green">8 active</span>
          </div>
          <div class="q-list" id="q-list"></div>
          <button class="q-add-btn" onclick="addQuestion()">
            ＋ Add Question
          </button>
        </div>

        <!-- Editor -->
        <div class="editor-panel" id="editor-panel">
          <div id="editor-content"></div>
        </div>

        <!-- Preview -->
        <div class="preview-panel">
          <div class="panel-head">
            <span class="panel-head-title">Live Preview</span>
            <span class="tag tag-gray">Mobile</span>
          </div>
          <div class="preview-wrap" id="preview-wrap"></div>
          <div class="status-bar">
            <div class="status-dot"></div>
            Updates as you type
          </div>
        </div>
      </div>
    </div>

    <!-- Toast -->
    <div class="toast" id="toast">
      <div class="toast-dot"></div>
      <span id="toast-msg">Saved!</span>
    </div>

    <!-- Emoji picker (shared) -->
    <div class="emoji-picker" id="emoji-picker">
      <span>😔</span><span>😰</span><span>💔</span><span>🌀</span
      ><span>💬</span> <span>✅</span><span>🔄</span><span>🆕</span
      ><span>🤷</span><span>🧠</span> <span>😴</span><span>😡</span
      ><span>💞</span><span>🎯</span><span>🌿</span> <span>👨‍👩‍👧</span
      ><span>🌐</span><span>📞</span><span>📹</span><span>🔀</span>
      <span>🌅</span><span>☀️</span><span>🌤️</span><span>🌆</span
      ><span>🌙</span> <span>📅</span><span>🏫</span><span>💼</span
      ><span>🏡</span><span>🚨</span> <span>📆</span><span>🔍</span
      ><span>🚻</span><span>👩</span><span>👨</span> <span>⚧</span
      ><span>🎉</span><span>❤️</span><span>⭐</span><span>🔥</span>
    </div>
@endsection
@push('js')
    <script>
        let questions = [
        {
          id: 1,
          label: "Getting started",
          title: "Why are you looking for help today?",
          sub: "Select the option that best describes your situation.",
          type: "single",
          required: true,
          options: [
            { emoji: "😔", text: "I'm struggling with depression or low mood" },
            { emoji: "😰", text: "I'm dealing with anxiety or stress" },
            { emoji: "💔", text: "I'm having relationship difficulties" },
            { emoji: "🌀", text: "I want to improve my overall wellbeing" },
            { emoji: "💬", text: "Something else" },
          ],
        },
        {
          id: 2,
          label: "Your background",
          title: "Have you been in therapy before?",
          sub: "This helps us set the right expectations for your sessions.",
          type: "single",
          required: true,
          options: [
            { emoji: "✅", text: "Yes, and it was helpful" },
            { emoji: "🔄", text: "Yes, but I want a different experience" },
            { emoji: "🆕", text: "No, this is my first time" },
            { emoji: "🤷", text: "I'm not sure what I'm looking for" },
          ],
        },
        {
          id: 3,
          label: "Your preferences",
          title: "What type of therapist do you prefer?",
          sub: "You can always change this later.",
          type: "single",
          required: false,
          options: [
            { emoji: "🚻", text: "No preference" },
            { emoji: "👩", text: "I prefer a female therapist" },
            { emoji: "👨", text: "I prefer a male therapist" },
            { emoji: "⚧", text: "I prefer a non-binary therapist" },
          ],
        },
        {
          id: 4,
          label: "Areas of focus",
          title: "What topics would you like to explore?",
          sub: "Select all that apply.",
          type: "multi",
          required: true,
          options: [
            { emoji: "🧠", text: "Anxiety" },
            { emoji: "😴", text: "Sleep issues" },
            { emoji: "😡", text: "Anger management" },
            { emoji: "💞", text: "Relationships" },
            { emoji: "🎯", text: "Self-esteem" },
            { emoji: "🌿", text: "Trauma" },
            { emoji: "👨‍👩‍👧", text: "Family issues" },
            { emoji: "🌐", text: "Other" },
          ],
        },
        {
          id: 5,
          label: "Your schedule",
          title: "How would you prefer to meet with your therapist?",
          sub: "All options are available on any device.",
          type: "single",
          required: true,
          options: [
            { emoji: "💬", text: "Text & messaging anytime" },
            { emoji: "📞", text: "Live phone sessions" },
            { emoji: "📹", text: "Live video sessions" },
            { emoji: "🔀", text: "A mix of all of the above" },
          ],
        },
        {
          id: 6,
          label: "Availability",
          title: "When are you usually available for sessions?",
          sub: "Choose your preferred time windows.",
          type: "multi",
          required: false,
          options: [
            { emoji: "🌅", text: "Early morning" },
            { emoji: "☀️", text: "Morning" },
            { emoji: "🌤️", text: "Afternoon" },
            { emoji: "🌆", text: "Evening" },
            { emoji: "🌙", text: "Late night" },
            { emoji: "📅", text: "Weekends only" },
          ],
        },
        {
          id: 7,
          label: "About you",
          title: "How would you describe yourself?",
          sub: "This helps us match you with someone who understands your life experience.",
          type: "single",
          required: false,
          options: [
            { emoji: "🏫", text: "Student" },
            { emoji: "💼", text: "Working professional" },
            { emoji: "🏡", text: "Parent or caregiver" },
            { emoji: "🌍", text: "Prefer not to say" },
          ],
        },
        {
          id: 8,
          label: "Final step",
          title: "How urgent is getting support for you right now?",
          sub: "We'll prioritize your match accordingly.",
          type: "single",
          required: true,
          options: [
            { emoji: "🚨", text: "I need help as soon as possible" },
            { emoji: "📆", text: "Within the next few weeks" },
            { emoji: "🔍", text: "I'm just exploring options" },
          ],
        },
      ];

      let activeId = 1;
      let emojiTarget = null; // {qId, optIdx}

      // ── Render sidebar list ───────────────────────────────────
      function renderList() {
        const el = document.getElementById("q-list");
        el.innerHTML = "";
        questions.forEach((q, i) => {
          const div = document.createElement("div");
          div.className = "q-item" + (q.id === activeId ? " active" : "");
          div.innerHTML = `
      <div class="q-item-num">${i + 1}</div>
      <div class="q-item-body">
        <div class="q-item-title">${q.title || "Untitled question"}</div>
        <div class="q-item-meta">${q.options.length} options · ${q.type === "multi" ? "Multi-select" : "Single"}</div>
      </div>
      <div class="q-item-drag" title="Drag to reorder">⠿</div>
    `;
          div.onclick = () => {
            activeId = q.id;
            render();
          };
          el.appendChild(div);
        });
      }

      // ── Render editor ─────────────────────────────────────────
      function renderEditor() {
        const q = questions.find((x) => x.id === activeId);
        if (!q) return;

        document.getElementById("editor-content").innerHTML = `
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
      <div>
        <div style="font-family:'Syne',sans-serif;font-size:16px;font-weight:700;">Edit Question</div>
        <div style="font-size:12px;color:var(--text3);margin-top:3px;">Question ${questions.indexOf(q) + 1} of ${questions.length}</div>
      </div>
      <button class="btn btn-danger btn-sm" onclick="deleteQuestion(${q.id})">🗑 Delete</button>
    </div>

    <div class="editor-section">
      <div class="field-label">Section Label</div>
      <input class="field-input" placeholder="e.g. Getting started" value="${q.label}" oninput="updateField(${q.id},'label',this.value)" />
    </div>

    <div class="editor-section">
      <div class="field-label">Question Title</div>
      <textarea class="field-input" rows="2" placeholder="Type your question..." oninput="updateField(${q.id},'title',this.value)">${q.title}</textarea>
    </div>

    <div class="editor-section">
      <div class="field-label">Helper Text <span style="color:var(--text3);font-weight:400;text-transform:none;letter-spacing:0;">(optional)</span></div>
      <input class="field-input" placeholder="Short description shown below the title..." value="${q.sub}" oninput="updateField(${q.id},'sub',this.value)" />
    </div>

    <div class="editor-section">
      <div class="field-label">Answer Type</div>
      <div class="type-grid">
        <div class="type-card ${q.type === "single" ? "selected" : ""}" onclick="setType(${q.id},'single')">
          <div class="type-card-icon">☑️</div>
          <div class="type-card-label">Single select</div>
        </div>
        <div class="type-card ${q.type === "multi" ? "selected" : ""}" onclick="setType(${q.id},'multi')">
          <div class="type-card-icon">☑️✅</div>
          <div class="type-card-label">Multi-select</div>
        </div>
        <div class="type-card ${q.type === "text" ? "selected" : ""}" onclick="setType(${q.id},'text')">
          <div class="type-card-icon">✏️</div>
          <div class="type-card-label">Free text</div>
        </div>
      </div>
    </div>

    <div class="editor-section" id="options-section" ${q.type === "text" ? 'style="display:none"' : ""}>
      <div class="field-label">Answer Options</div>
      <div class="options-list" id="options-list">
        ${q.options.map((opt, i) => renderOptionRow(q.id, opt, i)).join("")}
      </div>
      <button class="add-option-btn" onclick="addOption(${q.id})">＋ Add option</button>
    </div>

    <div class="editor-section">
      <div class="field-label">Settings</div>
      <div class="toggle-row">
        <div>
          <div class="toggle-label">Required</div>
          <div class="toggle-sub">User must answer to continue</div>
        </div>
        <div class="toggle ${q.required ? "on" : ""}" onclick="toggleRequired(${q.id})"></div>
      </div>
      <div class="toggle-row">
        <div>
          <div class="toggle-label">Show progress bar</div>
          <div class="toggle-sub">Display step counter on this slide</div>
        </div>
        <div class="toggle on" onclick="this.classList.toggle('on')"></div>
      </div>
    </div>

    <div class="editor-section">
      <div class="field-label">Order</div>
      <div class="field-row">
        <div class="field-group">
          <button class="btn btn-ghost" style="width:100%;justify-content:center" onclick="moveQuestion(${q.id},-1)">↑ Move up</button>
        </div>
        <div class="field-group">
          <button class="btn btn-ghost" style="width:100%;justify-content:center" onclick="moveQuestion(${q.id},1)">↓ Move down</button>
        </div>
        <div class="field-group">
          <button class="btn btn-ghost" style="width:100%;justify-content:center" onclick="duplicateQuestion(${q.id})">⧉ Duplicate</button>
        </div>
      </div>
    </div>
  `;
      }

      function renderOptionRow(qId, opt, i) {
        return `
    <div class="option-row" id="opt-row-${qId}-${i}">
      <span class="option-drag">⠿</span>
      <div class="option-emoji-btn" onclick="openEmojiPicker(event,${qId},${i})" title="Pick emoji">${opt.emoji}</div>
      <input class="option-input" value="${opt.text}" placeholder="Option text..." oninput="updateOption(${qId},${i},this.value)" />
      <button class="option-delete" onclick="removeOption(${qId},${i})">✕</button>
    </div>
  `;
      }

      // ── Render preview ────────────────────────────────────────
      function renderPreview() {
        const q = questions.find((x) => x.id === activeId);
        if (!q) return;
        const wrap = document.getElementById("preview-wrap");

        const isMulti = q.type === "multi";
        const isText = q.type === "text";

        let optionsHtml = "";
        if (isText) {
          optionsHtml = `<textarea style="width:100%;background:#f5f3ee;border:1.5px solid #e0ddd8;border-radius:10px;padding:12px;font-family:'DM Sans',sans-serif;font-size:13px;color:#1a2e25;outline:none;resize:none;height:80px" placeholder="Type your answer..."></textarea>`;
        } else if (isMulti) {
          optionsHtml = `<div class="preview-multi-grid">
      ${q.options.map((o) => `<div class="preview-multi-item"><div class="preview-multi-icon">${o.emoji}</div>${o.text}</div>`).join("")}
    </div>`;
        } else {
          optionsHtml = `<div class="preview-options">
      ${q.options.map((o) => `<div class="preview-option"><div class="preview-option-icon">${o.emoji}</div>${o.text}</div>`).join("")}
    </div>`;
        }

        wrap.innerHTML = `
    <div class="preview-card">
      <div class="preview-tag">${q.label || "Question"}</div>
      <div class="preview-title">${q.title || "Your question goes here"}</div>
      ${q.sub ? `<div class="preview-sub">${q.sub}</div>` : '<div style="margin-bottom:14px"></div>'}
      ${optionsHtml}
    </div>
  `;
      }

      // ── Mutations ─────────────────────────────────────────────
      function updateField(id, field, val) {
        const q = questions.find((x) => x.id === id);
        if (q) {
          q[field] = val;
          renderList();
          renderPreview();
        }
      }

      function setType(id, type) {
        const q = questions.find((x) => x.id === id);
        if (q) {
          q.type = type;
          const os = document.getElementById("options-section");
          if (os) os.style.display = type === "text" ? "none" : "";
          document.querySelectorAll(".type-card").forEach((c, i) => {
            c.classList.toggle(
              "selected",
              ["single", "multi", "text"][i] === type,
            );
          });
          renderPreview();
        }
      }

      function toggleRequired(id) {
        const q = questions.find((x) => x.id === id);
        if (q) {
          q.required = !q.required;
          const tog = document.querySelector(".toggle-row:first-child .toggle");
          if (tog) tog.classList.toggle("on", q.required);
        }
      }

      function addOption(id) {
        const q = questions.find((x) => x.id === id);
        if (!q) return;
        q.options.push({ emoji: "✨", text: "" });
        const list = document.getElementById("options-list");
        const div = document.createElement("div");
        div.innerHTML = renderOptionRow(
          id,
          q.options[q.options.length - 1],
          q.options.length - 1,
        );
        list.appendChild(div.firstElementChild);
        renderPreview();
      }

      function removeOption(qId, idx) {
        const q = questions.find((x) => x.id === qId);
        if (!q || q.options.length <= 1) return;
        q.options.splice(idx, 1);
        renderEditor();
        renderPreview();
      }

      function updateOption(qId, idx, val) {
        const q = questions.find((x) => x.id === qId);
        if (q && q.options[idx]) {
          q.options[idx].text = val;
          renderPreview();
        }
      }

      function addQuestion() {
        const newId = Math.max(...questions.map((q) => q.id)) + 1;
        questions.push({
          id: newId,
          label: "New section",
          title: "",
          sub: "",
          type: "single",
          required: false,
          options: [{ emoji: "✨", text: "" }],
        });
        activeId = newId;
        render();
        showToast("New question added");
      }

      function deleteQuestion(id) {
        if (questions.length <= 1) {
          showToast("Cannot delete the only question");
          return;
        }
        questions = questions.filter((q) => q.id !== id);
        activeId = questions[0].id;
        render();
        showToast("Question deleted");
      }

      function duplicateQuestion(id) {
        const q = questions.find((x) => x.id === id);
        if (!q) return;
        const newId = Math.max(...questions.map((x) => x.id)) + 1;
        const idx = questions.indexOf(q);
        const copy = JSON.parse(JSON.stringify(q));
        copy.id = newId;
        copy.title = copy.title + " (copy)";
        questions.splice(idx + 1, 0, copy);
        activeId = newId;
        render();
        showToast("Question duplicated");
      }

      function moveQuestion(id, dir) {
        const idx = questions.findIndex((q) => q.id === id);
        const newIdx = idx + dir;
        if (newIdx < 0 || newIdx >= questions.length) return;
        const tmp = questions[idx];
        questions[idx] = questions[newIdx];
        questions[newIdx] = tmp;
        render();
      }

      // ── Emoji picker ──────────────────────────────────────────
      function openEmojiPicker(e, qId, optIdx) {
        e.stopPropagation();
        emojiTarget = { qId, optIdx };
        const picker = document.getElementById("emoji-picker");
        picker.classList.add("open");
        const rect = e.target.getBoundingClientRect();
        picker.style.position = "fixed";
        picker.style.top = rect.bottom + 6 + "px";
        picker.style.left = rect.left + "px";
      }

      document
        .getElementById("emoji-picker")
        .querySelectorAll("span")
        .forEach((s) => {
          s.addEventListener("click", () => {
            if (!emojiTarget) return;
            const q = questions.find((x) => x.id === emojiTarget.qId);
            if (q && q.options[emojiTarget.optIdx]) {
              q.options[emojiTarget.optIdx].emoji = s.textContent;
              const btn = document.querySelector(
                `#opt-row-${emojiTarget.qId}-${emojiTarget.optIdx} .option-emoji-btn`,
              );
              if (btn) btn.textContent = s.textContent;
              renderPreview();
            }
            document.getElementById("emoji-picker").classList.remove("open");
            emojiTarget = null;
          });
        });

      document.addEventListener("click", () => {
        document.getElementById("emoji-picker").classList.remove("open");
      });

      // ── Toast ─────────────────────────────────────────────────
      function showToast(msg) {
        const t = document.getElementById("toast");
        document.getElementById("toast-msg").textContent = msg;
        t.classList.add("show");
        setTimeout(() => t.classList.remove("show"), 2500);
      }

      function previewFunnel() {
        window.open("betterhelp-funnel.html", "_blank");
        showToast("Opening preview…");
      }

      // ── Master render ─────────────────────────────────────────
      function render() {
        renderList();
        renderEditor();
        renderPreview();
      }

      render();
    </script>
@endpush