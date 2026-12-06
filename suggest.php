<?php
$categories = [
    "Computer Science",
    "Mathematics",
    "Business",
    "History",
    "Literature",
    "Science",
    "Psychology",
    "Other",
];

$values = [
    "name" => "",
    "email" => "",
    "title" => "",
    "author" => "",
    "category" => "",
    "reason" => "",
];
$errors = [];
$submitted = false;

function clean_value($key)
{
    return isset($_POST[$key]) ? trim($_POST[$key]) : "";
}

function escape($text)
{
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($values as $key => $unused) {
        $values[$key] = clean_value($key);
    }

    if ($values["name"] === "") {
        $errors["name"] = "Please enter your full name.";
    }

    if ($values["email"] === "") {
        $errors["email"] = "Please enter your email address.";
    } elseif (!filter_var($values["email"], FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Please enter a valid email address.";
    }

    if ($values["title"] === "") {
        $errors["title"] = "Please enter the title of the book you suggest.";
    }

    if ($values["category"] !== "" && !in_array($values["category"], $categories, true)) {
        $errors["category"] = "Please choose a subject from the list.";
    }

    $submitted = count($errors) === 0;
}

function field_class($errors, $key)
{
    return isset($errors[$key]) ? ' class="input-invalid"' : "";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Suggest a Book | Campus Library Hub</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="site-header">
    <div class="container header-inner">
      <a class="brand" href="index.html">Campus Library Hub</a>
      <nav aria-label="Main navigation">
        <ul class="nav-list">
          <li><a href="index.html">Home</a></li>
          <li><a href="listings.html">Catalog</a></li>
          <li><a href="suggest.php" class="active" aria-current="page">Suggest a Book</a></li>
          <li><a href="about.html">About</a></li>
        </ul>
      </nav>
    </div>
  </header>
  <main class="container">
    <h1>Suggest a Book</h1>
<?php if ($submitted): ?>
    <section class="confirmation">
      <h2>Thank you, <?php echo escape($values["name"]); ?>!</h2>
      <p>Your suggestion has been received. Here is what you submitted:</p>
      <dl class="summary-list">
        <dt>Name</dt>
        <dd><?php echo escape($values["name"]); ?></dd>
        <dt>Email</dt>
        <dd><?php echo escape($values["email"]); ?></dd>
        <dt>Book title</dt>
        <dd><?php echo escape($values["title"]); ?></dd>
        <dt>Author</dt>
        <dd><?php echo $values["author"] !== "" ? escape($values["author"]) : "Not provided"; ?></dd>
        <dt>Subject</dt>
        <dd><?php echo $values["category"] !== "" ? escape($values["category"]) : "Not provided"; ?></dd>
        <dt>Reason</dt>
        <dd><?php echo $values["reason"] !== "" ? escape($values["reason"]) : "Not provided"; ?></dd>
      </dl>
      <a class="button" href="suggest.php">Submit another suggestion</a>
    </section>
<?php else: ?>
    <p>Tell the library which book you would like it to add. Fields marked <span class="required-mark">*</span> are required.</p>
<?php if (count($errors) > 0): ?>
    <div class="alert-error" role="alert">
      <strong>Please fix the following before submitting:</strong>
      <ul>
<?php foreach ($errors as $message): ?>
        <li><?php echo escape($message); ?></li>
<?php endforeach; ?>
      </ul>
    </div>
<?php endif; ?>
    <form class="form-card" method="post" action="suggest.php" novalidate>
      <div class="field">
        <label for="name">Full name <span class="required-mark">*</span></label>
        <input type="text" id="name" name="name" value="<?php echo escape($values["name"]); ?>"<?php echo field_class($errors, "name"); ?>>
<?php if (isset($errors["name"])): ?>
        <span class="field-error"><?php echo escape($errors["name"]); ?></span>
<?php endif; ?>
      </div>
      <div class="field">
        <label for="email">Email address <span class="required-mark">*</span></label>
        <input type="email" id="email" name="email" value="<?php echo escape($values["email"]); ?>"<?php echo field_class($errors, "email"); ?>>
<?php if (isset($errors["email"])): ?>
        <span class="field-error"><?php echo escape($errors["email"]); ?></span>
<?php endif; ?>
      </div>
      <div class="field">
        <label for="title">Book title <span class="required-mark">*</span></label>
        <input type="text" id="title" name="title" value="<?php echo escape($values["title"]); ?>"<?php echo field_class($errors, "title"); ?>>
<?php if (isset($errors["title"])): ?>
        <span class="field-error"><?php echo escape($errors["title"]); ?></span>
<?php endif; ?>
      </div>
      <div class="field">
        <label for="author">Author</label>
        <input type="text" id="author" name="author" value="<?php echo escape($values["author"]); ?>">
      </div>
      <div class="field">
        <label for="category">Subject</label>
        <select id="category" name="category"<?php echo field_class($errors, "category"); ?>>
          <option value="">Choose a subject</option>
<?php foreach ($categories as $category): ?>
          <option value="<?php echo escape($category); ?>"<?php echo $values["category"] === $category ? " selected" : ""; ?>><?php echo escape($category); ?></option>
<?php endforeach; ?>
        </select>
<?php if (isset($errors["category"])): ?>
        <span class="field-error"><?php echo escape($errors["category"]); ?></span>
<?php endif; ?>
      </div>
      <div class="field">
        <label for="reason">Why should the library add it?</label>
        <textarea id="reason" name="reason" rows="4"><?php echo escape($values["reason"]); ?></textarea>
      </div>
      <button type="submit" class="button">Send suggestion</button>
    </form>
<?php endif; ?>
  </main>
  <footer class="site-footer">
    <div class="container">
      <p>Campus Library Hub &middot; Sample data for a course project</p>
    </div>
  </footer>
</body>
</html>
