<?php 
include './inc/header.php';
include './components/nav.php';
?>

<div class="container my-5">
  <h2 class="text-center text-primary mb-4">All Books Collection</h2>

  <div class="row g-4">
    <?php
    $books = [
      [
        "title" => "UGLY LOVE", 
        "image" => "./img/Ugly Love.jpg",
        "desc" => "<h5>By Colleen Hoover</h5>A heartbreaking romance about love, loss, and emotional walls that keep us from happiness."
      ],
      [
        "title" => "Thinking, Fast and Slow",
        "image" => "./img/Thinking, Fast and Slow by Daniel Kahneman.jpg",
        "desc" => "<h5>By Daniel Kahneman</h5>An exploration of the two systems that drive the way we think — fast, intuitive thinking and slow, deliberate reasoning."
      ],
      [
        "title" => "The Secret History", 
        "image" => "./Img/The Secret History.jpg",
        "desc" => "<h5>By Donna Tartt</h5>A dark, intellectual thriller about a group of elite students whose obsession with beauty and knowledge leads to murder."
      ],
      [
        "title" => "Your One Wild and Precious Life",
        "image" => "./Img/Your One Wild and Precious Life.jpg",
        "desc" => "<h5>By Maureen Gaffney</h5>A motivational guide to living fully, finding meaning, and creating a life filled with joy and purpose."
      ],
      [
        "title" => "The 7 Habits of Highly Effective People",
        "image" => "./Img/The 7 Habits of Highly Effective People.webp", 
        "desc" => "<h5>By Stephen R. Covey</h5>A life-changing classic that teaches powerful habits for personal and professional effectiveness."
      ],
      [
        "title" => "Rich Dad Poor Dad",
        "image" => "./Img/rich dad poor dad.webp", 
        "desc" => "<h5>By Robert T. Kiyosaki</h5>Reveals the secrets of financial independence and how to make your money work for you instead of working for money."
      ],
      [
        "title" => "Good Girl, Bad Blood",
        "image" => "./Img/Good Girl, Bad Blood.jpg",
        "desc" => "<h5>By Holly Jackson</h5>The thrilling sequel to 'A Good Girl’s Guide to Murder' — Pip thought she was done investigating, until a friend goes missing and danger returns to her town."
      ],
      [
        "title" => "The Let Them Theory", 
        "image" => "./Img/the let them theory.jpg",
        "desc" => "<h5>By Mel Robbins</h5>An empowering book that encourages you to let people do what they want — and focus on your peace, growth, and boundaries."
      ]
    ];

    foreach ($books as $book): ?>
      <div class="col-md-3">
        <div class="card h-100 shadow-sm book-card">
          <img src="<?php echo $book['image']; ?>" class="card-img-top" alt="<?php echo $book['title']; ?>">
          <div class="card-body text-center">
            <h5 class="card-title text-dark fw-bold"><?php echo $book['title']; ?></h5>
            <p class="card-text"><?php echo $book['desc']; ?></p>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<style>
  .book-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
  }
  .book-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.2);
  }
  .book-card img {
    height: 500px;
    object-fit: cover;
    border-radius: 10px 10px 0 0;
  }
  .card-body p {
    font-size: 0.95rem;
  }
</style>

<?php include './inc/footer.php'; ?>
