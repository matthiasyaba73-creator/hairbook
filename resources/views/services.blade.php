@extends('layouts.app')

@section('title', 'Nos services - HairBook')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<script src="https://cdn.tailwindcss.com"></script>
<style>
  .font-playfair { font-family: 'Playfair Display', serif; }
  .font-poppins { font-family: 'Poppins', sans-serif; }
  .service-card {
    transition: transform 0.3s, box-shadow 0.3s;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
  }
  .service-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
  }
  .btn-gold { background: #C99743; transition: all 0.3s; }
  .btn-gold:hover { background: #D4A85A; transform: translateY(-2px); }
  .service-image { height: 220px; object-fit: cover; width: 100%; }
</style>

<div class="bg-[#F8FAFC] py-16">
  <div class="max-w-7xl mx-auto px-5">
    <div class="text-center mb-12">
      <h1 class="font-playfair text-4xl md:text-5xl font-bold text-[#0B1020]">Nos services</h1>
      <p class="font-poppins text-gray-500 mt-2 text-lg">Découvrez nos prestations de coiffure réalisées par nos professionnels passionnés.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      <!-- Coupe homme -->
      <div class="service-card bg-white">
        <img class="service-image" src="{{ asset('images/services/coupe-homme.jpg') }}" alt="Coupe homme">
        <div class="p-5">
          <div class="flex justify-between items-start">
            <h3 class="font-playfair text-xl font-bold">Coupe homme</h3>
            <span class="text-[#D4A85A] font-bold text-lg">25 DT</span>
          </div>
          <p class="font-poppins text-gray-500 text-sm mt-1"><i class="bi bi-clock"></i> 30 min</p>
          <a href="{{ route('booking.step1') }}?service_id=1" class="mt-4 block text-center bg-[#C99743] hover:bg-[#D4A85A] text-white font-semibold py-2 rounded-lg transition">Réserver</a>
        </div>
      </div>

      <!-- Coupe femme -->
      <div class="service-card bg-white">
        <img class="service-image" src="{{ asset('images/services/coupe-femme.jpg') }}" alt="Coupe femme">
        <div class="p-5">
          <div class="flex justify-between items-start">
            <h3 class="font-playfair text-xl font-bold">Coupe femme</h3>
            <span class="text-[#D4A85A] font-bold text-lg">35 DT</span>
          </div>
          <p class="font-poppins text-gray-500 text-sm mt-1"><i class="bi bi-clock"></i> 45 min</p>
          <a href="{{ route('booking.step1') }}?service_id=2" class="mt-4 block text-center bg-[#C99743] hover:bg-[#D4A85A] text-white font-semibold py-2 rounded-lg transition">Réserver</a>
        </div>
      </div>

      <!-- Brushing -->
      <div class="service-card bg-white">
        <img class="service-image" src="{{ asset('images/services/brushing.jpg') }}" alt="Brushing">
        <div class="p-5">
          <div class="flex justify-between items-start">
            <h3 class="font-playfair text-xl font-bold">Brushing</h3>
            <span class="text-[#D4A85A] font-bold text-lg">20 DT</span>
          </div>
          <p class="font-poppins text-gray-500 text-sm mt-1"><i class="bi bi-clock"></i> 30 min</p>
          <a href="{{ route('booking.step1') }}?service_id=3" class="mt-4 block text-center bg-[#C99743] hover:bg-[#D4A85A] text-white font-semibold py-2 rounded-lg transition">Réserver</a>
        </div>
      </div>

      <!-- Coloration -->
      <div class="service-card bg-white">
        <img class="service-image" src="{{ asset('images/services/coloration.jpg') }}" alt="Coloration">
        <div class="p-5">
          <div class="flex justify-between items-start">
            <h3 class="font-playfair text-xl font-bold">Coloration</h3>
            <span class="text-[#D4A85A] font-bold text-lg">55 DT</span>
          </div>
          <p class="font-poppins text-gray-500 text-sm mt-1"><i class="bi bi-clock"></i> 90 min</p>
          <a href="{{ route('booking.step1') }}?service_id=4" class="mt-4 block text-center bg-[#C99743] hover:bg-[#D4A85A] text-white font-semibold py-2 rounded-lg transition">Réserver</a>
        </div>
      </div>

      <!-- Taille barbe (si le fichier s'appelle barbe.jpg.jpg, on garde le nom exact) -->
      <div class="service-card bg-white">
        <img class="service-image" src="{{ asset('images/services/barbe.jpg') }}" alt="Taille de barbe">
        <div class="p-5">
          <div class="flex justify-between items-start">
            <h3 class="font-playfair text-xl font-bold">Taille de barbe</h3>
            <span class="text-[#D4A85A] font-bold text-lg">15 DT</span>
          </div>
          <p class="font-poppins text-gray-500 text-sm mt-1"><i class="bi bi-clock"></i> 20 min</p>
          <a href="{{ route('booking.step1') }}?service_id=5" class="mt-4 block text-center bg-[#C99743] hover:bg-[#D4A85A] text-white font-semibold py-2 rounded-lg transition">Réserver</a>
        </div>
      </div>

      <!-- Coiffure événement (image par défaut temporaire) -->
      <div class="service-card bg-white">
        <img class="service-image" src="https://placehold.co/600x400/0B1020/D4A85A?text=Coiffure+%C3%A9v%C3%A9nement" alt="Coiffure événement">
        <div class="p-5">
          <div class="flex justify-between items-start">
            <h3 class="font-playfair text-xl font-bold">Coiffure événement</h3>
            <span class="text-[#D4A85A] font-bold text-lg">65 DT</span>
          </div>
          <p class="font-poppins text-gray-500 text-sm mt-1"><i class="bi bi-clock"></i> 75 min</p>
          <a href="{{ route('booking.step1') }}?service_id=6" class="mt-4 block text-center bg-[#C99743] hover:bg-[#D4A85A] text-white font-semibold py-2 rounded-lg transition">Réserver</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection