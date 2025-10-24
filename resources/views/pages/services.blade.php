@extends('layouts.app')

@section('contenu')

<main class="container py-5">

  <section id="services" class="mb-5">
    <h2 class="h4 mb-3">Services</h2>
    <div class="row g-3">
      <div class="col-md-4">
        <div class="card h-100">
          <div class="card-body">
            <h5 class="card-title">Service 1</h5>
            <p class="card-text">Courte description du service 1.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100">
          <div class="card-body">
            <h5 class="card-title">Service 2</h5>
            <p class="card-text">Courte description du service 2.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100">
          <div class="card-body">
            <h5 class="card-title">Service 3</h5>
            <p class="card-text">Courte description du service 3.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

</main>

@endsection