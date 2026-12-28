<?php
include './affichage.php';

// AJOUT ou MODIFICATION d'un tag
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $sql = "SELECT * FROM categories WHERE id=:id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(":id", (int)$_GET['id']);
    $stmt->execute();
    $categorie = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    var_dump($_POST);
    $sql = "INSERT INTO categories(nom) VALUES(:nom)";
}




?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ShopManager — Back-office</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 text-slate-800 antialiased">

    <!-- Sidebar fixe -->
    <aside class="flex flex-col justify-between border-b border-slate-200 bg-white p-4 lg:fixed lg:inset-y-0 lg:left-0 lg:w-64 lg:border-b-0 lg:border-r">
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <a href="backoffice.php" class="flex items-center gap-2">
                    <span class="flex h-7 w-7 items-center justify-center rounded-md bg-teal-700 text-xs font-bold text-white">SM</span>
                    <span class="text-sm font-bold text-slate-900">Admin</span>
                </a>
                <a href="index.php" class="rounded-md bg-slate-100 px-2 py-1 text-[11px] font-semibold text-teal-700 hover:bg-teal-50">
                    Front-office;
                </a>
            </div>

            <nav class="space-y-1 text-xs">
                <a href="#produits" class="block rounded-md bg-teal-50 px-3 py-2 font-semibold text-teal-800">Produits</a>
                <a href="#taxonomie" class="block rounded-md px-3 py-2 text-slate-600 hover:bg-slate-100">Catégories</a>
                <a href="#taxonomie" class="block rounded-md px-3 py-2 text-slate-600 hover:bg-slate-100">Tags</a>
            </nav>
        </div>

        <p class="mt-4 text-[11px] text-slate-400 lg:mt-0">ShopManager · CRUD</p>
    </aside>

    <!-- Main -->
    <main class="space-y-5 p-5 lg:pl-[17.5rem]">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h1 class="text-xl font-bold text-slate-900">Back-office</h1>
                <p class="text-xs text-slate-500">Produits, catégories et tags</p>
            </div>
            <span class="rounded-md border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">
                Message validation OK
            </span>
        </div>

        <!-- KPI compacts -->
        <section class="grid grid-cols-3 gap-3">
            <div class="rounded-lg border border-slate-200 bg-white p-3">
                <p class="text-[11px] text-slate-400">Produits</p>
                <p class="text-lg font-bold"></p>
            </div>
            <div class="rounded-lg border border-slate-200 bg-white p-3">
                <p class="text-[11px] text-slate-400">categories </p>
                <p class="text-lg font-bold">categorie </p>
            </div>
            <div class="rounded-lg border border-slate-200 bg-white p-3">
                <p class="text-[11px] text-slate-400">Tags</p>
                <p class="text-lg font-bold"></p>
            </div>
        </section>

        <!-- Produits -->
        <section id="produits" class="grid grid-cols-1 items-start gap-4 xl:grid-cols-[1.6fr_1fr]">
            <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white">
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-slate-200 bg-slate-50 text-slate-500">
                        <tr>
                            <th class="px-3 py-2.5">Produit</th>
                            <th class="px-3 py-2.5">Catégorie</th>
                            <th class="px-3 py-2.5">Tags</th>
                            <th class="px-3 py-2.5">Prix</th>
                            <th class="px-3 py-2.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($produits as $p) : ?>
                            <tr>
                                <td class="px-3 py-2.5 font-medium"><?php echo $p['nom'] ?></td>
                                <td class="px-3 py-2.5"><span class="rounded bg-teal-50 px-1.5 py-0.5 text-[10px] font-semibold text-teal-700"><?php echo $p['categorie'] ?> </span></td>
                                <td class="px-3 py-2.5 text-slate-500"><?php echo $p['tag'] ?></td>
                                <td class="px-3 py-2.5 font-semibold"><?php echo $p['prix'] ?> DH </td>
                                <td class="px-3 py-2.5 text-right whitespace-nowrap space-x-1">
                                    <button type="button" class="rounded border border-slate-300 px-2 py-0.5 text-[11px]"> <a href="./backoffice.php?id=<?= $p['id'] ?>">Modifier</a></button>
                                    <button type="button" class="rounded bg-red-50 px-2 py-0.5 text-[11px] text-red-700"><a href="./backoffice.php?id=<?= $p['id'] ?>">Supprimer</a></button>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    </tbody>
                </table>
            </div>

            <form action="#" method="post" class="space-y-2.5 rounded-lg border border-slate-200 bg-white p-4 text-xs">
                <h2 class="text-sm font-bold">Produit</h2>
                <input type="text" name="name" placeholder="Nom" required class="w-full rounded border border-slate-300 px-2.5 py-1.5" />
                <div class="grid grid-cols-2 gap-2">
                    <input type="number" name="price" step="0.01" min="0" placeholder="Prix" required class="rounded border border-slate-300 px-2.5 py-1.5" />
                    <select name="category_id" class="rounded border border-slate-300 bg-white px-2 py-1.5">
                        <option value="1">Audio</option>
                        <option value="2">Bureau</option>
                        <option value="3">Accessoires</option>
                    </select>
                </div>
                <div class="flex flex-wrap gap-1.5">
                    <label class="inline-flex items-center gap-1 rounded border border-slate-200 px-2 py-0.5"><input type="checkbox" name="tags[]" value="1" /> Nouveau</label>
                    <label class="inline-flex items-center gap-1 rounded border border-slate-200 px-2 py-0.5"><input type="checkbox" name="tags[]" value="2" /> Promo</label>
                    <label class="inline-flex items-center gap-1 rounded border border-slate-200 px-2 py-0.5"><input type="checkbox" name="tags[]" value="3" /> Sans fil</label>
                </div>
                <textarea name="description" rows="2" placeholder="Description" class="w-full rounded border border-slate-300 px-2.5 py-1.5"></textarea>
                <button type="submit" class="w-full rounded bg-teal-700 py-1.5 font-semibold text-white hover:bg-teal-800">Enregistrer</button>
            </form>
        </section>

        <!-- Catégories & Tags -->
        <section id="taxonomie" class="grid grid-cols-1 gap-4 md:grid-cols-2 items-start">
            <div class="rounded-lg border border-slate-200 bg-white p-4 text-xs">
                <!-- categories -->
                <h2 class="mb-2.5 text-sm font-bold">Catégories</h2>
                <form action="backoffice.php" method="post" class="mb-3 flex gap-2">
                    <input type="hidden" name="categorie_form" id="<?= $categorie['id'] ?? "" ?>">
                    <input type="text" name="category_name" value="<?= $categorie['nom'] ?? "" ?>" placeholder="Nouvelle catégorie" required class="flex-1 rounded border border-slate-300 px-2.5 py-1.5" />
                    <button type="submit" class="rounded bg-teal-700 px-3 font-semibold text-white"> <a href="">Ajouter</a></button>
                </form>
                <ul class="divide-y divide-slate-100">
                    <?php foreach ($categories as $c): ?>
                        <li class="flex items-center justify-between py-1.5">
                            <span>
                                <?php echo $c['nom'] ?>
                            </span>
                            <span class="space-x-1">
                                <a href="#" class="rounded border px-1.5 py-0.5 text-[11px]">Modifier</a>
                                <!-- <button type="button" class="rounded border px-1.5 py-0.5 text-[11px]"><a href="./backoffice.php?id=<?= $c['id'] ?>#taxonomie">Modifier</a></button> -->
                                <a href="#" class="rounded bg-red-50 px-1.5 py-0.5 text-[11px] text-red-700">Supprimer</a>
                            </span>
                        </li>
                    <?php endforeach ?>
                </ul>
            </div>

            <div class="rounded-lg border border-slate-200 bg-white p-4 text-xs">
                <!-- tags -->
                <h2 class="mb-2.5 text-sm font-bold">Tags</h2>
                <form action="ajouter_tag.php" method="post" class="mb-3 flex gap-2">
                    <input type="text" name="tag_name" placeholder="Nouveau tag" required class="flex-1 rounded border border-slate-300 px-2.5 py-1.5" />
                    <input type="submit" name="ajouter_tag" class="rounded bg-teal-700 px-3 font-semibold text-white" value="ajouter">
                </form>
                <ul class="divide-y divide-slate-100 h-min">
                    <?php foreach ($tags as $t): ?>
                        <li class="flex items-center justify-between py-1.5"><span><?php echo $t['nom'] ?></span>
                            <span class="space-x-1">
                                <a href="backoffice.php.php?id=<?=$t['id']?>" class="rounded border px-1.5 py-0.5 text-[11px]">Modifier</a>
                                <a href="backoffice.php?id=<?=$t['id']?>" class="rounded bg-red-50 px-1.5 py-0.5 text-[11px] text-red-700">Supprimer</a>
                            </span>
                        </li>
                    <?php endforeach ?>
                </ul>
            </div>
        </section>
    </main>
</body>

</html>
|