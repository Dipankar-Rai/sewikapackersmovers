<?php
$htmlcontent = '';
$htmlcontent1 = '';
$htmlcontent2 = '';
$htmlcontent3 = '';
$htmlcontent4 = '';
// bihar 
if (strtolower($city) == "") {
   $htmlcontent = "

   ";
   $htmlcontent1 = "
   
   ";
   $htmlcontent2 = "
   
   ";
} elseif (strtolower($city) == "") {
   $htmlcontent = "";
   $htmlcontent1 = "
   
   ";
   $htmlcontent2 = "
   
   ";
} else {
   $htmlcontent = "<h3>Sewika Packers & Movers - The Best $city Packers and Movers</h3>


<p>The excitement of moving to a new place settles in the cold harsh reality of packing, transporting, and unpacking. We offer the perfect relocation support in $city is Sewika Packers and Movers. Any shift or movement of the household, office shifting, car transportation or warehousing needs are all handled by us in a complete relocation manner customized to your needs. With several years of experience working with the latest technology and maintaining excellence in customer satisfaction, Sewika Packers & Movers stand as one of the foremost trusted Packers & Movers of $city.</p>";
   $htmlcontent1 = "<h3>Our Major Service</h3>



<h4>Home Relocation Services in $city</h4>
<p>Relocating your home is not merely moving objects; it’s relocating memories and comfort. At Sewika Packers & Movers, your belongings are treated like ours. We pack, handle, and deliver your furniture, kitchen items, electronics, and personal belongings safely and in a timely manner.</p>


<h4>Office Relocation Service</h4>

<p>Corporate relocation demands speed and accuracy. We reduce downtime by providing fast and smooth office relocation services in $city. Our staff disassembles the furniture of offices, packs critical documents, and facilitates a smooth relocation. </p>


<h4>Bike & Car Transportation </h4>

<p>Moving your two-wheeler or four-wheeler? Our car and bike shifting service in $city guarantees your car reaches the destination scratch-free on time, with full documentation assistance and insurance protection. </p>


<h4>Loading and Unloading Services</h4>

<p>Heavy lifting? Don’t worry. Our experienced loaders take care of everything, loading it methodically and unloading it cautiously to avoid damage. </p>


<h4>Warehouses & Storage Solutions </h4>


<p>Temporary storage of your goods? Our clean, secure and climate-controlled warehousing facilities in $city provide short-term and Long-term storage with 24/7 security monitoring.</p>";
   $htmlcontent2 = '
<div class="p-4 bg-light rounded shadow-sm">
    <h4 class="mb-4 fw-bold text-dark">Advantage of Availing Sewika Packers & Movers in ' . $city . '</h4>
    
    <p class="mb-3">Selecting a good Packers & Movers firm can make all the difference. Below are some of the key advantages of hiring <strong>Sewika</strong>:</p>

    <ul class="list-unstyled">
        <li class="mb-4">
            <span class="fw-semibold text-dark mb-1 fs-5"><i class="fas fa-cogs me-2 text-success"></i>Tailored Moving Plans</span>
            <p class="mb-0">Every move is unique. We provide tailored packages according to your specific needs and budget—whether it’s just transport or full packing.</p>
        </li>
        <li class="mb-4">
            <span class="fw-semibold text-dark mb-1 fs-5"><i class="fas fa-map-marker-alt me-2 text-success"></i>Real-Time Tracking</span>
            <p class="mb-0">Monitor your shipment anytime, anywhere using our GPS tracking system. Stay updated throughout the move.</p>
        </li>
        <li class="mb-4">
            <span class="fw-semibold text-dark mb-1 fs-5"><i class="fas fa-shield-alt me-2 text-success"></i>Insurance Coverage</span>
            <p class="mb-0">For your peace of mind, we offer transit insurance on all items, keeping you protected against unforeseen issues.</p>
        </li>
        <li class="mb-4">
            <span class="fw-semibold text-dark mb-1 fs-5"><i class="fas fa-door-open me-2 text-success"></i>Door-to-Door Service</span>
            <p class="mb-0">From your current doorstep to your new one, we handle the full relocation process end-to-end in ' . $city . '.</p>
        </li>
        <li class="mb-0">
            <span class="fw-semibold text-dark mb-1 fs-5"><i class="fas fa-truck-moving me-2 text-success"></i>Experienced Drivers</span>
            <p class="mb-0">Our skilled drivers know both local and national routes, ensuring smooth, secure, and timely delivery even under tough conditions.</p>
        </li>
    </ul>
</div>';
$htmlcontent3 = '
  <h5 class="fw-bold text-dark">Our Reach Throughout ' . $city . '</h5>
  <p>We take pride in reaching every corner and niche of ' . $city . ', both in metropolitan areas and far-flung suburbs. Be it a high-rise building, a bungalow, or an industrial complex — we’ve got you covered. Our well-entrenched logistics network throughout the city means we’re never far from your reach and ready to serve.</p>

  <h5 class="fw-bold text-dark mt-4">Our Mission and Values</h5>
  <p>At Sewika Packers & Movers, our vision is centered around redefining the relocation experience with innovation, transparency, and commitment. We see a world where every move — big or small — is executed with excellence and care.</p>
  
  <ul class="list-unstyled ps-3">
    <li class="mb-2"><strong>Integrity:</strong> We deliver on our commitments and maintain honesty in our transactions.</li>
    <li class="mb-2"><strong>Customer Satisfaction:</strong> Your peace of mind is our priority.</li>
    <li class="mb-2"><strong>Efficiency:</strong> We value your time and do what we say.</li>
    <li><strong>Safety:</strong> Your items are valuable; we handle them as such.</li>
  </ul>
';
$htmlcontent4 = '
  <h4 class="fw-bold text-dark">Final Thoughts</h4>
  <p>In a city as vibrant as ' . $city . ', you need a relocation partner who knows the neighbourhood, respects your time, and treats your belongings with the highest care. Sewika Packers & Movers is not a common moving company — we are your relocation partners committed to bringing smiles one move at a time.</p>

  <p>Therefore, the next time you look for <strong>“best Packers & Movers in ' . $city . '”</strong>, keep in mind that Sewika is only a call away!</p>
';

}
