<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="blob"></div>
    <div class="container" style="display: flex; flex-direction: column; overflow: hidden; padding: 2.5rem;">
        <div class="split-layout" style="grid-template-columns: 400px 1fr; height: 100%; gap: 3rem;">
            <!-- Left Side: Title & Info -->
            <div style="display: flex; flex-direction: column; justify-content: center; height: 100%;">
                <header class="header" style="text-align: left; margin: 0;">
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem;">
                        <span style="background: var(--primary); width: 50px; height: 6px; border-radius: 10px;"></span>
                        <span style="color: var(--primary); font-weight: 700; text-transform: uppercase; letter-spacing: 2px; font-size: 0.85rem;">Database CMS v2.0</span>
                    </div>
                    
                    <h1 style="font-size: 3.8rem; line-height: 1.05; margin-bottom: 2rem; font-weight: 800;">
                        SQL Trigger <br>
                        <span style="background: linear-gradient(to right, var(--primary), var(--secondary)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Innovation Hub</span>
                    </h1>
                    
                    <p style="font-size: 1.15rem; line-height: 1.7; margin-bottom: 3rem; color: var(--text-muted); max-width: 90%;">
                        Real-time database automation for a modern College Management System. Explore 7 core integrity modules.
                    </p>
                    
                    <div style="background: rgba(99,102,241,0.08); border-left: 5px solid var(--primary); padding: 2rem; border-radius: 0 24px 24px 0; max-width: 85%;">
                        <h4 style="margin: 0; color: var(--primary); display: flex; align-items: center; gap: 0.8rem; font-size: 1.1rem;">
                            <i class="fa-solid fa-microchip"></i>
                            System Overview
                        </h4>
                        <div style="font-size: 0.95rem; margin-top: 1rem; color: var(--text-muted); display: grid; gap: 0.5rem;">
                            <div style="display: flex; justify-content: space-between;"><span>Database Engine:</span> <span style="color: var(--text-main); font-weight: 600;">MySQL 8.0</span></div>
                            <div style="display: flex; justify-content: space-between;"><span>Trigger Count:</span> <span style="color: var(--text-main); font-weight: 600;">12 Active</span></div>
                            <div style="display: flex; justify-content: space-between;"><span>Response Time:</span> <span style="color: #10b981; font-weight: 600;">< 2ms</span></div>
                        </div>
                    </div>
                </header>
            </div>

            <!-- Right Side: The Modules -->
            <div class="scroll-zone" style="padding: 1rem 1rem 3rem 1rem;">
                <div class="dashboard-grid stagger-in" style="grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem;">
                    <?php 
                        $icons = [
                            1 => 'fa-user-check',
                            2 => 'fa-file-invoice-dollar',
                            3 => 'fa-shield-halved',
                            4 => 'fa-history',
                            5 => 'fa-user-tie',
                            6 => 'fa-trash-can-arrow-up',
                            7 => 'fa-calculator'
                        ];
                    ?>
                    <?php foreach ($tasks as $id => $task): ?>
                        <a href="<?= base_url("tasks/$id") ?>" class="card" style="min-height: 240px;">
                            <div>
                                <div class="icon-box" style="transform: translateY(-10px);">
                                    <i class="fa-solid <?= $icons[$id] ?>"></i>
                                </div>
                                <span class="task-id" style="margin-top: 0.5rem;">Module 0<?= $id ?></span>
                                <h3 style="font-size: 1.6rem; margin: 0.8rem 0;"><?= $task['title'] ?></h3>
                                <p style="font-size: 0.95rem; line-height: 1.5; color: var(--text-muted);"><?= $task['desc'] ?></p>
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.8rem; color: var(--primary); font-weight: 700; font-size: 1rem; margin-top: 1rem;">
                                <span>Inspect Module</span>
                                <i class="fa-solid fa-arrow-right-long"></i>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
