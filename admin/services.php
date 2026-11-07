<?php

require_once __DIR__ . '/access.php';
require_once __DIR__ . '/Service.php';

// Lidhjet hapin formen, kurse POST dergon ndryshimin.
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$action = $isPost ? formValue('action') : ($_GET['action'] ?? 'add');
$id = filter_var($isPost ? formValue('id') : ($_GET['id'] ?? ''), FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

$name = '';
$description = '';
$price = '';
$error = '';
$list = [];

try {
    $services = new Service(adminDatabase());

    if ($isPost && !validFormToken()) {
        http_response_code(403);
        exit('Formulari ka skaduar. Rifresko faqen dhe provo përsëri.');
    }

    if (!in_array($action, ['add', 'edit', 'delete'], true) || ($action !== 'add' && $id === false)) {
        http_response_code(422);
        $error = 'Zgjidh një veprim dhe një shërbim të vlefshëm.';
        $action = 'add';
    } elseif ($isPost && $action === 'delete') {
        // Sherbimi fshihet pasi dergohet formulari i konfirmimit.
        if ($services->delete($id)) {
            $_SESSION['service_message'] = 'Shërbimi u fshi.';
            header('Location: services.php', true, 303);
            exit;
        }

        http_response_code(404);
        $error = 'Shërbimi nuk u gjet.';
        $action = 'add';
    } elseif ($isPost) {
        $name = trim(formValue('name'));
        $description = trim(formValue('description'));
        // Ne databaze e dergojme cmimin me pike, edhe kur shkruhet me presje.
        $price = str_replace(',', '.', trim(formValue('price')));

        if ($name === '' || $description === ''
            || !mb_check_encoding([$name, $description], 'UTF-8')
            || mb_strlen($name, 'UTF-8') > 100
            || mb_strlen($description, 'UTF-8') > 500) {
            http_response_code(422);
            $error = 'Shkruaj një emër deri në 100 shenja dhe një përshkrim deri në 500 shenja.';
        } elseif (!preg_match('/^[0-9]{1,6}(?:\.[0-9]{1,2})?$/D', $price)) {
            http_response_code(422);
            $error = 'Shkruaj një çmim nga 0 deri në 999999,99 me deri në dy shifra dhjetore.';
        } elseif ($action === 'edit' && !$services->update($id, $name, $description, $price)) {
            http_response_code(404);
            $error = 'Shërbimi nuk u gjet.';
            $action = 'add';
        } else {
            if ($action === 'add') {
                $services->create($name, $description, $price);
            }

            $_SESSION['service_message'] = 'Shërbimi u ruajt.';
            header('Location: services.php', true, 303);
            exit;
        }
    } elseif ($action !== 'add') {
        // I marrim te dhenat per ndryshim ose per konfirmim te fshirjes.
        $service = $services->find($id);

        if ($service === false) {
            http_response_code(404);
            $error = 'Shërbimi nuk u gjet.';
            $action = 'add';
        } else {
            $name = $service['name'];
            $description = $service['description'];
            $price = $service['price'];
        }
    }

    $list = $services->findAll();
} catch (RuntimeException $exception) {
    http_response_code(503);
    $error = 'Shërbimet nuk janë të disponueshme për momentin.';
    $action = 'add';
}

$message = $_SESSION['service_message'] ?? '';
unset($_SESSION['service_message']);

$pageTitle = 'Menaxhimi i shërbimeve';
$currentPage = 'admin';
$basePath = '../';
include __DIR__ . '/../includes/header.php';
?>

<main class="container">
    <section class="section admin-section">
        <p><a href="index.php">Kthehu te kërkesat</a></p>
        <h1>Menaxhimi i shërbimeve</h1>

        <?php if ($message !== ''): ?>
            <p class="form-success" role="status"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <p class="form-error" role="alert"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <?php if ($action === 'delete'): ?>
            <h2>Fshi shërbimin</h2>
            <p>A dëshiron ta fshish shërbimin <strong><?php echo htmlspecialchars($name); ?></strong>?</p>
            <form method="post" action="services.php" class="admin-status-form">
                <input type="hidden" name="form_token" value="<?php echo $_SESSION['form_token']; ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?php echo (int) $id; ?>">
                <button type="submit" class="button">Po, fshije</button>
                <a href="services.php">Anulo</a>
            </form>
        <?php else: ?>
            <h2><?php echo $action === 'edit' ? 'Ndrysho shërbimin' : 'Shto shërbim'; ?></h2>
            <form method="post" action="services.php" class="account-form">
                <input type="hidden" name="form_token" value="<?php echo $_SESSION['form_token']; ?>">
                <input type="hidden" name="action" value="<?php echo $action; ?>">
                <?php if ($action === 'edit'): ?>
                    <input type="hidden" name="id" value="<?php echo (int) $id; ?>">
                <?php endif; ?>

                <label for="name">Emri</label>
                <input id="name" name="name" maxlength="100" required
                    value="<?php echo htmlspecialchars($name); ?>">

                <label for="description">Përshkrimi</label>
                <textarea id="description" name="description" rows="3" maxlength="500" required><?php echo htmlspecialchars($description); ?></textarea>

                <label for="price">Çmimi (€)</label>
                <input id="price" name="price" inputmode="decimal" maxlength="9" required
                    value="<?php echo htmlspecialchars($price); ?>">

                <button type="submit" class="button">Ruaj shërbimin</button>
                <?php if ($action === 'edit'): ?>
                    <a href="services.php">Anulo ndryshimin</a>
                <?php endif; ?>
            </form>

            <h2>Lista e shërbimeve</h2>
            <?php if ($list === [] && $error === ''): ?>
                <p>Ende nuk ka shërbime të shtuara.</p>
            <?php endif; ?>

            <?php foreach ($list as $service): ?>
                <article class="repair-item">
                    <h3><?php echo htmlspecialchars($service['name']); ?></h3>
                    <p class="repair-description"><?php echo htmlspecialchars($service['description']); ?></p>
                    <p><strong>Çmimi:</strong> <?php echo htmlspecialchars($service['price']); ?> €</p>
                    <div class="admin-status-form">
                        <a href="services.php?action=edit&amp;id=<?php echo (int) $service['id']; ?>">Ndrysho</a>
                        <a href="services.php?action=delete&amp;id=<?php echo (int) $service['id']; ?>">Fshi</a>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
