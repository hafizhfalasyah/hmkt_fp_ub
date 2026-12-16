<?php
/**
 * Sidebar admin bersama. Set $active_menu sebelum meng-include file ini.
 */
$active_menu = $active_menu ?? '';
$menu_items = [
    'dashboard'   => ['dashboard.php',   '🏠 Dashboard'],
    'structure'   => ['structure.php',   '🏢 Struktur Organisasi'],
    'program'     => ['program.php',     '📋 Program Kerja'],
    'information' => ['information.php', 'ℹ️ Informasi'],
    'study_group' => ['study_group.php', '📚 Kelompok Studi'],
    'merchandise' => ['merchandise.php', '🎁 Merchandise'],
    'account'     => ['account.php',     '👤 Akun Admin'],
];
?>
<aside class="w-64 bg-blue-900 text-white h-screen p-6 fixed">
    <h2 class="text-2xl font-bold mb-6">Admin Panel</h2>
    <nav>
        <ul>
            <?php foreach ($menu_items as $key => [$href, $label]): ?>
                <li class="mb-4"><a href="<?php echo $href; ?>" class="block py-2 px-4 rounded <?php echo $key === $active_menu ? 'bg-blue-700' : 'hover:bg-blue-700'; ?>"><?php echo $label; ?></a></li>
            <?php endforeach; ?>
            <li class="mt-6"><a href="logout.php" class="block py-2 px-4 rounded bg-red-600 hover:bg-red-700">🔴 Logout</a></li>
        </ul>
    </nav>
</aside>
