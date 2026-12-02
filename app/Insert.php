<?php

require __DIR__ . '/db.php';

$errors = [];

if (isset($_POST['submit_customer'])) {

    $FirstName = trim($_POST['FirstName'] ?? '');
    $LastName  = trim($_POST['LastName'] ?? '');
    $Email     = trim($_POST['Email'] ?? '') ?: null;
    $Phone     = trim($_POST['Phone'] ?? '') ?: null;
    $Add1      = trim($_POST['Add1'] ?? '');
    $Add2      = trim($_POST['Add2'] ?? '') ?: null;
    $City      = trim($_POST['City'] ?? '');
    $State     = trim($_POST['State'] ?? '');
    $Zip       = trim($_POST['Zip'] ?? '');

    if ($FirstName === '') $errors[] = 'First Name is required.';
    if ($LastName === '') $errors[] = 'Last Name is required.';
    if ($Add1 === '') $errors[] = 'Address is required.';
    if ($City === '') $errors[] = 'City is required.';
    if ($State === '') $errors[] = 'State is required.';
    if ($Zip === '') $errors[] = 'Zip is required.';

    if ($Email && !filter_var($Email, FILTER_VALIDATE_EMAIL))
        $errors[] = 'Invalid email address.';

    if (empty($errors)) {

        try {

            $stmt = $pdo->prepare("
                INSERT INTO Customers
                (
                    FirstName,
                    LastName,
                    Email,
                    Phone,
                    Add1,
                    Add2,
                    City,
                    State,
                    Zip
                )
                VALUES
                (
                    :FirstName,
                    :LastName,
                    :Email,
                    :Phone,
                    :Add1,
                    :Add2,
                    :City,
                    :State,
                    :Zip
                )
            ");

            $stmt->execute([
                ':FirstName' => $FirstName,
                ':LastName'  => $LastName,
                ':Email'     => $Email,
                ':Phone'     => $Phone,
                ':Add1'      => $Add1,
                ':Add2'      => $Add2,
                ':City'      => $City,
                ':State'     => $State,
                ':Zip'       => $Zip
            ]);

            header('Location: read.php?added=1');
            exit;

        } catch (PDOException $e) {

            error_log($e->getMessage());
            $errors[] = 'Database error.';
        }
    }
}
?><h1>Add Customer</h1>
<p>
    <a href="read.php">View Customer List</a>
</p>
<?php if (!empty($errors)): ?>
<ul>
    <?php foreach ($errors as $e): ?>
        <li><?= htmlspecialchars($e) ?></li>
    <?php endforeach; ?>
</ul>
<?php endif; ?>

<form method="post">

    <label>
        First Name:
        <input type="text" name="FirstName" required>
    </label><br><br>

    <label>
        Last Name:
        <input type="text" name="LastName" required>
    </label><br><br>

    <label>
        Email:
        <input type="email" name="Email">
    </label><br><br>

    <label>
        Phone:
        <input type="text" name="Phone">
    </label><br><br>

    <label>
        Address 1:
        <input type="text" name="Add1" required>
    </label><br><br>

    <label>
        Address 2:
        <input type="text" name="Add2">
    </label><br><br>

    <label>
        City:
        <input type="text" name="City" required>
    </label><br><br>

    <label>
        State:
        <input type="text" name="State" maxlength="2" required>
    </label><br><br>

    <label>
        Zip:
        <input type="text" name="Zip" required>
    </label><br><br>

    <button type="submit" name="submit_customer">
        Add Customer
    </button>

</form>
