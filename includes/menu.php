<header>
    <h1>Japan Journey</h1>
</header>
<div id="wrapper">
    <?php $currentPage = basename($_SERVER['SCRIPT_FILENAME']); ?>
    <nav>
        <ul>
            <li><a href="index.php" <?php if ($currentPage == 'index.php') {echo 'id="here"';} ?>>Home</a></li>
            <li><a href="blog.php" <?php if ($currentPage == 'blog.php') {
                                        echo 'id="here"';
                                    } ?>>Blog</a></li>
            <li><a href="gallery.php" <?php if ($currentPage == 'gallery.php') {
                                            echo 'id="here"';
                                        } ?>>Gallery</a></li>
            <li><a href="contact.php" <?php if ($currentPage == 'contact.php') {
                                            echo 'id="here"';
                                        } ?>>Contact</a></li>
        </ul>
    </nav>
    </ul>
    </nav>
    <main>
        <h2>A journey through Japan with PHP</h2>
        <p>One of the benefits of using PHP . . .</p>
        <figure>
            <img src="images/water_basin.jpg" alt="Maiko& mdash;trainee geishas in Kyoto"
                width="340" height="205" class="picBorder">
            <figcaption>Maiko& mdash;trainee geishas in Kyoto</figcaption>
        </figure>
        <p>Ut enim ad minim veniam, quis nostrud . . .</p>
        <p>Eu fugiat nulla pariatur. Ut labore et dolore . . .</p>
        <p>Sed do eiusmod tempor incididunt ullamco . . .</p>
    </main>
    <footer>
        <p>& copy; 2006& ndash;2021 David Powers</p>
    </footer>
</div>