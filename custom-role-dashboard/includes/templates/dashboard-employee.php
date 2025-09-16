<?php
if (!defined('ABSPATH')) exit; // جلوگیری از دسترسی مستقیم به فایل

$current_user = wp_get_current_user();

// گرفتن امتیاز کلی و تجربه کاری
$total_points = intval(get_user_meta($current_user->ID, 'total_points', true));
$exp_points   = intval(get_user_meta($current_user->ID, 'experience_points', true));

$plugin_url = plugin_dir_url(dirname(__DIR__));

// آواتار سفارشی یا پیش‌فرض
$avatar_id  = get_user_meta($current_user->ID, 'custom_avatar', true);
$avatar_url = $avatar_id
    ? wp_get_attachment_url($avatar_id)
    : $plugin_url . 'assets/default-avatar.png';

// دریافت تسک‌ها
$active_tasks = get_posts([
    'post_type'   => 'task',
    'post_status' => 'publish',
    'meta_query'  => [[
        'key'     => 'assigned_to',
        'value'   => $current_user->ID,
        'compare' => '=',
        'type'    => 'NUMERIC'
    ]]
]);

// دریافت تمرین‌ها
$exercise_posts = get_posts([
    'post_type'   => 'exercise',
    'post_status' => 'publish',
    'meta_query'  => [[
        'key'     => 'assigned_to',
        'value'   => $current_user->ID,
        'compare' => '=',
        'type'    => 'NUMERIC'
    ]]
]);
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8"/>
    <title>داشبورد کارمندان</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        // تغییر نمایش بخش‌ها با کلیک روی منو
        function showSection(sec, btn) {
            document.querySelectorAll('.content-section').forEach(s => s.classList.add('hidden'));
            document.getElementById(sec).classList.remove('hidden');
            document.querySelectorAll('nav ul li button').forEach(b => b.classList.remove('bg-lime-500/5'));
            document.getElementById(btn).classList.add('bg-lime-500/5');
        }

        document.addEventListener('DOMContentLoaded', () => {
            showSection('tasks', 'tasksBtn');

            // به‌روزرسانی ساعت تهران
            function updateTime() {
                const now = new Date();
                const utc = now.getTime() + now.getTimezoneOffset() * 60000;
                const tehran = new Date(utc + 3.5 * 3600000);
                const h = String(tehran.getHours()).padStart(2, '0'),
                    m = String(tehran.getMinutes()).padStart(2, '0'),
                    s = String(tehran.getSeconds()).padStart(2, '0');
                document.getElementById('tehranClock').textContent = `${h}:${m}:${s}`;
            }
            updateTime();
            setInterval(updateTime, 1000);

            // تایمر شمارش معکوس تمرین‌ها و تسک‌ها
            document.querySelectorAll('.countdown').forEach(el => {
                const end = parseInt(el.dataset.end, 10);
                function tick() {
                    const diff = Math.max(end - Date.now(), 0);
                    const h = Math.floor(diff / 3600000),
                        m = Math.floor((diff % 3600000) / 60000),
                        s = Math.floor((diff % 60000) / 1000);
                    el.textContent = `${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
                }
                tick();
                setInterval(tick, 1000);
            });
        });
    </script>
</head>
<body class="bg-neutral-950 text-neutral-200 font-sans">
<div class="flex h-screen">
    <!-- سایدبار -->
    <aside class="w-64 bg-neutral-900/90 backdrop-blur-md shadow-xl rounded-l-2xl flex flex-col">
        <div class="px-6 py-6 flex flex-col items-center border-b border-neutral-800">
            <!-- ساعت تهران -->
            <div class="text-center mb-4 w-full">
                <p class="text-sm text-neutral-400 mb-1">به وقت تهران</p>
                <p id="tehranClock" class="text-xl font-bold text-lime-400">00:00:00</p>
            </div>

            <!-- آواتار کاربر -->
            <div class="w-28 h-28 rounded-full ring-4 ring-lime-400 shadow-lg overflow-hidden mb-3 mx-auto">
                <?php
                echo get_avatar(
                    $current_user->ID,
                    120,
                    '',
                    '',
                    ['class' => 'w-full h-full object-cover']
                );
                ?>
            </div>

            <!-- نام و لقب کاربر -->
            <h2 class="text-lg font-bold text-center"><?php echo esc_html($current_user->display_name); ?></h2>
            <p class="text-sm text-neutral-400 text-center"><?php echo esc_html(get_user_meta($current_user->ID, 'nickname', true)); ?></p>

            <!-- امتیاز و تجربه کاری -->
            <div class="flex items-center justify-between w-full bg-neutral-800/50 rounded-xl mt-5 p-3 shadow-sm">
                <div class="flex items-center gap-2">
                    <span class="text-yellow-400">⭐</span>
                    <span><?php echo $total_points; ?></span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-lime-400">🔥</span>
                    <span><?php echo $exp_points; ?> XP</span>
                </div>
            </div>

            <!-- منوی ناوبری -->
            <nav class="flex-1 p-4">
                <ul class="space-y-4">
                    <?php
                    $menu_items = [
                        'tasks' => ['label' => 'برنامه کاری', 'icon' => 'tasks.svg'],
                        'exercise' => ['label' => 'تمرین روزانه', 'icon' => 'exercise.svg'],
                        'attendance' => ['label' => 'وضعیت حضور', 'icon' => 'attendance.svg'],
                        'profile' => ['label' => 'مشخصات من', 'icon' => 'profile.svg'],
                        'notifications' => ['label' => 'اطلاعیه‌ها', 'icon' => 'notifications.svg'],
                    ];
                    foreach ($menu_items as $id => $item): ?>
                        <li>
                            <button id="<?php echo $id; ?>Btn"
                                    onclick="showSection('<?php echo $id; ?>','<?php echo $id; ?>Btn')"
                                    class="animated-button">
                                <img src="<?php echo esc_url($plugin_url . 'assets/icons/' . $item['icon']); ?>"
                                     class="custom-icon" alt="<?php echo esc_attr($item['label']); ?>"/>
                                <span class="text"><?php echo esc_html($item['label']); ?></span>
                                <span class="circle"></span>
                            </button>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- محتوای اصلی -->
    <main class="flex-1 p-8 overflow-y-auto">

        <!-- بخش تسک‌ها -->
        <div id="tasks" class="content-section">
            <div class="bg-neutral-900/80 rounded-2xl p-6 shadow-xl mb-8">
                <h1 class="text-2xl font-bold mb-6">برنامه کاری</h1>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($active_tasks as $task):
                        $end_ts = strtotime(get_post_meta($task->ID, 'task_end', true)) * 1000;
                        $pts = intval(get_post_meta($task->ID, 'task_points', true));
                        ?>
                        <div class="group relative overflow-hidden rounded-2xl bg-neutral-950 p-6 shadow-2xl">
                            <div class="absolute -top-1/2 left-1/2 h-64 w-64
                                -translate-x-1/2 rounded-full bg-lime-500/10 blur-3xl
                                group-hover:bg-lime-500/20 transition-all duration-700">
                            </div>
                            <div class="relative flex flex-col gap-4">
                                <h3 class="font-semibold text-lg"><?php echo esc_html($task->post_title); ?></h3>
                                <p class="text-sm text-neutral-400"><?php echo esc_html($task->post_content); ?></p>
                                <div class="flex justify-between text-sm text-neutral-400">
                                    <span>⏱ باقیمانده:
                                        <span class="font-mono countdown" data-end="<?php echo esc_attr($end_ts); ?>">00:00:00</span>
                                    </span>
                                    <span>⭐ امتیاز: <?php echo $pts; ?></span>
                                </div>
                                <div class="flex gap-3 mt-4">
                                    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="flex-1">
                                        <?php wp_nonce_field('complete_task', 'complete_task_nonce'); ?>
                                        <input type="hidden" name="action" value="complete_task">
                                        <input type="hidden" name="task_id" value="<?php echo intval($task->ID); ?>">
                                        <button class="w-full px-4 py-2 rounded-lg bg-green-500/20 text-green-400
                                                       hover:bg-green-500/30 transition">انجام شد</button>
                                    </form>
                                    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="flex-1">
                                        <?php wp_nonce_field('cancel_task', 'cancel_task_nonce'); ?>
                                        <input type="hidden" name="action" value="cancel_task">
                                        <input type="hidden" name="task_id" value="<?php echo intval($task->ID); ?>">
                                        <button class="w-full px-4 py-2 rounded-lg bg-red-500/20 text-red-400
                                                       hover:bg-red-500/30 transition">لغو شد</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- بخش تمرین روزانه -->
        <div id="exercise" class="content-section hidden">
            <div class="bg-neutral-900/80 rounded-2xl p-6 shadow-xl">
                <h1 class="text-2xl font-bold mb-6">تمرین روزانه</h1>

                <?php
                // تفکیک تمرین‌ها به فعال و آرشیو
                $active_exercises = [];
                $archived_exercises = [];
                foreach ($exercise_posts as $ex) {
                    $status = get_post_meta($ex->ID, 'exercise_status_' . $current_user->ID, true);
                    if ($status === 'done') {
                        $archived_exercises[] = $ex;
                    } else {
                        $active_exercises[] = $ex;
                    }
                }
                ?>

                <!-- نمایش تمرین‌های فعال -->
                <?php if (!empty($active_exercises)): ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php foreach ($active_exercises as $ex):
                            $end_ts = strtotime(get_post_meta($ex->ID, 'exercise_end', true)) * 1000;
                            $pts = intval(get_post_meta($ex->ID, 'exercise_points', true));
                            ?>
                            <div class="group relative overflow-hidden rounded-2xl bg-neutral-950 p-6 shadow-2xl">
                                <div class="absolute -top-1/2 left-1/2 h-64 w-64
                                    -translate-x-1/2 rounded-full bg-lime-500/10 blur-3xl
                                    group-hover:bg-lime-500/20 transition-all duration-700">
                                </div>
                                <div class="relative flex flex-col gap-4">
                                    <h3 class="font-semibold text-lg"><?php echo esc_html($ex->post_title); ?></h3>
                                    <p class="text-sm text-neutral-400"><?php echo esc_html($ex->post_content); ?></p>
                                    <div class="flex justify-between text-sm text-neutral-400">
                                        <span>⏱ باقیمانده:
                                            <span class="font-mono countdown" data-end="<?php echo esc_attr($end_ts); ?>">00:00:00</span>
                                        </span>
                                        <span>⭐ تجربه کاری: <?php echo $pts; ?></span>
                                    </div>
                                    <div class="flex gap-3 mt-4">
                                        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="flex-1">
                                            <?php wp_nonce_field('complete_exercise', 'complete_exercise_nonce'); ?>
                                            <input type="hidden" name="action" value="complete_exercise">
                                            <input type="hidden" name="exercise_id" value="<?php echo intval($ex->ID); ?>">
                                            <button class="w-full px-4 py-2 rounded-lg bg-green-500/20 text-green-400
                                                           hover:bg-green-500/30 transition">انجام شد</button>
                                        </form>
                                        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="flex-1">
                                            <?php wp_nonce_field('cancel_exercise', 'cancel_exercise_nonce'); ?>
                                            <input type="hidden" name="action" value="cancel_exercise">
                                            <input type="hidden" name="exercise_id" value="<?php echo intval($ex->ID); ?>">
                                            <button class="w-full px-4 py-2 rounded-lg bg-red-500/20 text-red-400
                                                           hover:bg-red-500/30 transition">لغو شد</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-neutral-400">هیچ تمرین فعالی وجود ندارد.</p>
                <?php endif; ?>

                <!-- بخش آرشیو تمرین‌ها -->
                <?php if (!empty($archived_exercises)): ?>
                    <div class="mt-8 bg-neutral-800/40 rounded-xl p-4">
                        <h2 class="text-xl font-semibold mb-4">آرشیو تمرین‌ها</h2>
                        <ul class="space-y-2">
                            <?php foreach ($archived_exercises as $ex): ?>
                                <li class="flex items-center justify-between bg-neutral-900/60 p-3 rounded-lg">
                                    <span><?php echo esc_html($ex->post_title); ?></span>
                                    <span class="text-sm text-green-400">انجام‌شده</span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- سایر بخش‌ها -->
        <div id="attendance" class="content-section hidden">
            <div class="bg-neutral-900/80 rounded-2xl p-6 shadow-xl">
                <h1 class="text-2xl font-bold mb-6">وضعیت حضور</h1>
                <p class="text-neutral-400">در این بخش وضعیت حضور شما نمایش داده می‌شود.</p>
            </div>
        </div>
        <div id="profile" class="content-section hidden">
            <div class="bg-neutral-900/80 rounded-2xl p-6 shadow-xl">
                <h1 class="text-2xl font-bold mb-6">مشخصات من</h1>
                <p class="text-neutral-400">اطلاعات فردی و شغلی شما در اینجا قرار می‌گیرد.</p>
            </div>
        </div>
        <div id="notifications" class="content-section hidden">
            <div class="bg-neutral-900/80 rounded-2xl p-6 shadow-xl">
                <h1 class="text-2xl font-bold mb-6">اطلاعیه‌ها</h1>
                <p class="text-neutral-400">آخرین اطلاعیه‌های سازمان در اینجا نمایش داده می‌شوند.</p>
            </div>
        </div>

    </main>
</div>
</body>
</html>
