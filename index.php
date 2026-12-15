<?php
require_once 'functions.php';
page_start('Home');
?>
<section class="hero">
    <p class="eyebrow">University Department</p>
    <h1>Student Information Management Portal</h1>
    <p class="lead">A central platform for student registration, academic information and student enquiries.</p>
    <div class="actions">
        <a class="button" href="register.php">Create student account</a>
        <a class="button button-outline" href="login.php">Student login</a>
    </div>
</section>
<section class="grid two">
    <article class="panel">
        <h2>About the department</h2>
        <p>Welcome to the university department portal. The portal supports access to student information and provides a structured way to maintain student records.</p>
    </article>
    <article class="panel">
        <h2>Portal services</h2>
        <ul class="feature-list">
            <li>Student account registration and secure login</li>
            <li>Personal student dashboard</li>
            <li>Student record search and maintenance by administrators</li>
            <li>Responsive access on desktop and mobile devices</li>
        </ul>
    </article>
</section>
<?php page_end(); ?>
