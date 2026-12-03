@extends('backend.layouts.app')

@section('main')
  <main class="app-main">
    <div class="app-content-header">
      <div class="container-fluid">
        <h1 class="mb-0 fs-3">Sample Page</h1>
      </div>
    </div>

    <div class="app-content">
      <div class="container-fluid">
        <div class="card">
          <div class="card-header">
            <h2 class="card-title">Welcome</h2>
          </div>
          <div class="card-body">
            This sample page uses the shared backend header, sidebar, styles, and scripts.
          </div>
        </div>
      </div>
    </div>
  </main>
@endsection
