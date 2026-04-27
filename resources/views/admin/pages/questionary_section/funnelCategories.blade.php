@extends('admin.layout.admin-layout')
@push('css')
  <style>
    .page-header {
      display: flex;
      flex-direction: column;
      flex-wrap: wrap;
      margin-bottom: 48px;
    }

    .page-label {
      font-size: 11px;
      font-weight: 600;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: black;
      margin-bottom: 12px;
    }

    .page-title {
      font-family: 'Syne', sans-serif;
      font-size: 36px;
      font-weight: 800;
      letter-spacing: -0.8px;
      color: #eeeef0;
      margin-bottom: 10px;
    }

    .page-sub {
      font-size: 15px;
      color: #6b7280;
      /*max-width: 420px; */
      margin: 0 0;
      line-height: 1.6;
    }

    .cards-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
      gap: 20px;
      max-width: 1000px;
      margin: 0 auto;
    }

    .card {
      background: #ffffff;
      border: 1.5px solid rgba(255, 255, 255, 0.07);
      border-radius: 18px;
      padding: 28px 24px;
      cursor: pointer;
      transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
    }

    .card:hover {
      transform: translateY(-4px);
      box-shadow: 0 16px 48px rgba(0, 0, 0, 0.4);
      border-color: var(--c);
    }

    .card.selected {
      transform: translateY(-3px);
      border-color: var(--c);
      box-shadow: 0 0 0 1px var(--c), 0 16px 48px rgba(0, 0, 0, 0.35);
    }

    .card-individual {
      --c: #60a5fa;
    }


    .card-name {
      font-family: 'Syne', sans-serif;
      font-size: 20px;
      font-weight: 700;
      letter-spacing: -0.3px;
      color: black;
      margin-bottom: 8px;
    }

    .card-desc {
      font-size: 13px;
      color: #6b7280;
      line-height: 1.6;
      margin-bottom: 20px;
    }

    .card-footer {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .card-questions {
      font-size: 12px;
      font-weight: 500;
      color: var(--c);
      background: color-mix(in srgb, var(--c) 10%, transparent);
      border: 1px solid color-mix(in srgb, var(--c) 25%, transparent);
      padding: 3px 10px;
      border-radius: 99px;
    }

    .card-arrow {
      width: 28px;
      height: 28px;
      border-radius: 50%;
      border: 1.5px solid rgba(255, 255, 255, 0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 13px;
      color: #4b5563;
      transition: all 0.2s;
    }

    .card:hover .card-arrow,
    .card.selected .card-arrow {
      background: var(--c);
      border-color: var(--c);
      color: #0f1117;
    }

    @media (max-width: 540px) {
      body {
        padding: 32px 16px 48px;
      }

      .page-title {
        font-size: 28px;
      }

      .cards-grid {
        grid-template-columns: 1fr 1fr;
        gap: 12px;
      }

      .card {
        padding: 20px 16px;
      }
    }

    @media (max-width: 360px) {
      .cards-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
@endpush
@section('body')
  <div class="page-header">
    <div class="page-label">Therapy Funnels</div>
    <div class="page-sub">Select the type of therapy funnel you'd like to manage.</div>
  </div>

  <div class="cards-grid">
    @if (isset($theraphy_types) && Count($theraphy_types) > 0)
      @foreach ($theraphy_types as $theraphy_type)
        <a href="{{ route('questionary.index', ['theraphy_type_id' => $theraphy_type->id]) }}"
          style="text-decoration: none;">
          <div class="card card-individual" data-id="{{ $theraphy_type->id }}" onclick="selectCard(this)">
            <div class="card-name">{{ $theraphy_type->name }}</div>
            <div class="card-desc">{{ $theraphy_type->label }}</div>
            <div class="card-footer">
              <div class="card-questions">{{ $theraphy_type->questionaries->count() }} questions</div>
              <div class="card-arrow">→</div>
            </div>
          </div>
        </a>
      @endforeach
    @endif
  </div>
@endsection

@push('js')
  <script>
    function selectCard(el) {
      document.querySelectorAll('.card').forEach(c => c.classList.remove('selected'));
      el.classList.add('selected');
      localStorage.setItem('theraphy_type_id', el.getAttribute('data-id'));
    }
  </script>
@endpush
