@extends('admin.common.app')

@section('main')

<div class="page-wrapper">
    <div class="page-content">

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">📢 Agent Notice / Patti Control</h5>
            </div>

            <div class="card-body">

                {{-- Success Message --}}
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Notice Form --}}
                <form method="POST" action="{{ route('admin.notice.save') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Notice Message (Agent Patti)
                        </label>

                        <textarea
                            name="message"
                            rows="4"
                            class="form-control"
                            placeholder="Yahan agent ke liye notice likhe..."
                            required
                        ></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            💾 Save Notice
                        </button>

                        <button type="reset" class="btn btn-secondary">
                            🔄 Clear
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
