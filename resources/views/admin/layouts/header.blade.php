
<!--
<div class="container mt-3">
  <div class="mt-4 p-5 bg-primary text-white rounded" style="border-radius:10px;">
    <img width="100" height="100" src="{{asset('img/logo.png')}}" alt="Avartar" class="avartar">
    <h1>Header PTungdungwebcdk6</h1> </br>
        
  </div>
</div>
-->
<div class="container mt-3">
<div id="demo" class="carousel slide" data-bs-ride="carousel">

  <!-- Indicators/dots -->
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
  </div>
  
  <!-- The slideshow/carousel -->
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="{{asset('img/bn-mk1.jpg')}}" alt="1" class="d-block" style="width:100%">
      
    </div>
    <div class="carousel-item">
      <img src="{{asset('img/bn-mk2.jpg')}}" alt="2" class="d-block" style="width:100%">
      
    </div>
    <div class="carousel-item">
      <img src="{{asset('img/bn-mk3.jpg')}}" alt="3" class="d-block" style="width:100%">
      
    </div>
  </div>
  
  <!-- Left and right controls/icons -->
  <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>
</div>