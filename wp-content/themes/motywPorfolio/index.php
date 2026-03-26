<?php get_header(); ?>

    <main>
        <section class="hero" id="hero">
            <!-- <h1>Dawid Szmigielski-Paćko</h1> -->
            <h1><?php bloginfo('name'); ?></h1>
            <h2>Junior Frontend</h2>
        </section>
        <section class="about" id="about">
            <h2>O mnie</h2>
            <p>Jestem uczniem 4 klasy technikum z pasją do programowania. Lubię tworzyć praktyczne projekty i rozwijać
                swoją wiedze. Poza programowaniem, moim głównym zainteresowaniem są treningi MMA i chodzenie na siłownię
            </p>
        </section>
        <section class="skills" id="skills">
            <h2>Umiejętności</h2>
            <ul>
                <li>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/html.png" alt="html icon">
                    <p>Html, Css, Js - strony internetowe</p>
                </li>
                <li>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/sql.png" alt="sql icon">
                    <p>SQL - podstawy baz danych</p>
                </li>
                <li>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/php.png" alt="php icon">
                    <p>Php - obsługa formularzy</p>
                </li>
                <li>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/python.png" alt="python icon">
                    <p>Python - Proste programy konsolowe</p>
                </li>
                <li>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/android.png" alt="android icon">
                    <p>Android Studio - aplikacje mobilne w java</p>
                </li>
                <li>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/github.png" alt="github icon">
                    <p>Git, GitHub - zarządzanie repozytoriami</p>
                </li>
            </ul>
        </section>
        <section class="projects" id="projects">
            <h2>Projekty</h2>
            <div>
                <article>
                    <h3>Landing Page</h3>
                    <p>prosta strona landing page z FrontEnd Mentor</p>
                    <a href="https://github.com/Dubidek17/FrontEnd_Mentor-Landing_Page?tab=readme-ov-file">GitHub</a>
                </article>
                <article>
                    <h3>Mini Portfolio</h3>
                    <p>kolejna strona z FrontEnd Mentor</p>
                    <a
                        href="https://github.com/Dubidek17/FrontEnd_Mentor-Social_Links_Profile?tab=readme-ov-file">GitHub</a>
                </article>
                <article>
                    <h3>Liczenie Palindromów</h3>
                    <p>prosty program w pythonie, który liczy ilość palindromów w zdaniu</p>
                    <a
                        href="https://github.com/Dubidek17/palindromes_in_a_sentence/blob/main/palindromes_in_a_sentence.py">GitHub</a>
                </article>
                <article>
                    <h3>Dziennik wagi - niedokończony</h3>
                    <p>Niedokończona aplikacja w android studio, dzięki której można śledzić swoją wagę</p>
                    <a href="https://github.com/Dubidek17/weight_tracker">GitHub</a>
                </article>
            </div>
        </section>
    </main>

<?php get_footer(); ?>