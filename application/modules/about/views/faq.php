<section class="page-title" style="background-image: url('<?= base_url('assets/images/breadcrumb.jpg'); ?>')">
  <div class="auto-container">
    <h1>About Us</h1>
    <ul class="bread-crumb clearfix">
      <li><a href="<?= site_url('') ?>">Home</a></li>
      <li>About US</li>
    </ul>
  </div>
</section>
<?php
$Sewika_faqs = [
  [
    'q' => 'What is the mission of Sewika Packers and Movers?',
    'a' => 'The company provides a complete service for relocating items. This includes packing and loading the household and workplace, taking things to their next destination by truck and unloading them from the truck and into your location; we can also provide assistance with unpacking.'
  ],
  [
    'q' => 'Is your service only for big house shifting?',
    'a' => 'No. Some customers shift full houses, some shift only a few items. Students, working professionals, families - we handle all types of moves.'
  ],
  [
    'q' => 'How does the home shifting process usually start?',
    'a' => 'Normally, it starts with a simple discussion. We understand how much stuff you have, where it needs to go, and by when. After that, packing and transport are planned.'
  ],
  [
    'q' => 'Do you also shift offices?',
    'a' => 'Yes, we do. Office shifting is handled a little differently because time matters more there. Files, systems, and furniture are moved carefully so work can resume quickly.'
  ],
  [
    'q' => 'I am worried about damage. How safe is the shifting?',
    'a' => 'That worry is normal. Safety mainly depends on packing and handling. We use proper materials and trained workers so things don’t get damaged easily.'
  ],
  [
    'q' => 'What kind of packing material do you actually use?',
    'a' => 'It depends on the item. Boxes, bubble wrap, foam, stretch film - sometimes even wooden packing. There is no one-rule packing for everything.'
  ],
  [
    'q' => 'Who will lift and load the goods?',
    'a' => 'Our own staff handles loading and unloading. We don’t randomly hire people on the moving day. That reduces mistakes and damage.'
  ],
  [
    'q' => 'Can you move my car or bike also?',
    'a' => 'Yes, we transport cars and bikes. Before loading, basic checks are done and the vehicle is secured properly for the journey.'
  ],
  [
    'q' => 'I only have bags and cartons. Will you still help?',
    'a' => 'Yes. Many customers shift only luggage or a few cartons. We regularly handle such small moves.'
  ],
  [
    'q' => 'If an item is destroyed, what will I be able to do?',
    'a' => 'If insurance is taken, we guide you through the claim process. Photos and details are required. Final approval comes from the insurance company.'
  ],
  [
    'q' => 'How do you calculate the shifting charges?',
    'a' => 'Charges depend on distance, number of items, packing required, vehicle size, and manpower. That’s why prices differ from one move to another.'
  ],
  [
    'q' => 'Will the cost change after booking?',
    'a' => 'No. Once everything is discussed and agreed, we do not add surprise charges later.'
  ],
  [
    'q' => 'When should I contact you before shifting?',
    'a' => 'Earlier is always better. Around a week in advance gives enough time to plan properly, especially during busy periods.'
  ],
  [
    'q' => 'If I have doubts during shifting, whom do I talk to?',
    'a' => 'You can contact our support team directly. We prefer customers ask questions rather than stay confused.'
  ]
];
?>
<section class="Sewika-faq-section py-5">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="Sewika-faq-title">FAQs</h2>
      <p class="Sewika-faq-subtitle">
        People usually don’t ask fancy questions when they are planning a move. They ask practical things - cost, safety, timing, and what can go wrong. Below are answers we give every week to real customers.
      </p>
    </div>

    <div class="accordion sewika-faq-accordion" id="sewikaFaq">
      <?php foreach ($Sewika_faqs as $index => $faq): 
        $collapseId = 'sewikaFaq' . $index;
      ?>
      <div class="accordion-item">
        <span class="accordion-header">
          <button class="accordion-button <?= $index !== 0 ? 'collapsed' : '' ?>"
                  data-bs-toggle="collapse"
                  data-bs-target="#<?= $collapseId ?>">
            <?= $faq['q']; ?>
          </button>
        </span>
        <div id="<?= $collapseId ?>"
             class="accordion-collapse collapse <?= $index === 0 ? 'show' : '' ?>"
             data-bs-parent="#sewikaFaq">
          <div class="accordion-body">
            <?= $faq['a']; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<style>
  .Sewika-faq-section {
    background: #f8f9fa;
  }

  .Sewika-faq-title {
    font-weight: 700;
    letter-spacing: 0.5px;
  }

  .Sewika-faq-subtitle {
    max-width: 750px;
    margin: 0 auto;
    color: #555;
  }

  .sewika-faq-accordion .accordion-item {
    border: none;
    border-radius: 12px;
    margin-bottom: 15px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
    overflow: hidden;
  }

  .sewika-faq-accordion .accordion-button {
    font-weight: 600;
    padding: 18px 22px;
    background: #ffffff;
    color: #222;
  }

  .sewika-faq-accordion .accordion-button:not(.collapsed) {
    background:  #c12c19;
    color: #fff;
  }

  .sewika-faq-accordion .accordion-button:focus {
    box-shadow: none;
  }

  .sewika-faq-accordion .accordion-body {
    padding: 20px 22px;
    background: #ffffff;
    color: #444;
    line-height: 1.7;
  }
</style>