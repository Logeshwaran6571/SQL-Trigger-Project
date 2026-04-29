<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - Trigger Demo</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="blob"></div>
    <div class="container" style="max-width: 1600px; height: 100vh; overflow: hidden; display: flex; flex-direction: column; padding: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-shrink: 0;">
            <div>
                <a href="<?= base_url('/') ?>" style="color: var(--primary); text-decoration: none; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem; font-weight: 600;">
                    <i class="fa-solid fa-arrow-left"></i>
                    Back to Dashboard
                </a>
                <h1 style="font-size: 2.5rem; margin: 0;"><?= $title ?></h1>
            </div>
            <div style="text-align: right;">
                <span class="task-id">Module Demonstration</span>
                <div style="color: var(--text-muted);">SQL Trigger Validation Active</div>
            </div>
        </div>

        <!-- Floating Alerts (Toast style to not disturb layout) -->
        <div style="position: absolute; top: 2rem; left: 50%; transform: translateX(-50%); z-index: 1000; width: 100%; max-width: 600px; display: flex; flex-direction: column; gap: 1rem; pointer-events: none;">
            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success" style="background: rgba(16, 185, 129, 0.95); backdrop-filter: blur(8px); color: white; border-radius: 12px; padding: 1rem 1.5rem; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 10px 30px rgba(16, 185, 129, 0.2); pointer-events: auto;">
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <i class="fa-solid fa-circle-check"></i>
                        <?= session()->getFlashdata('success') ?>
                    </div>
                    <i class="fa-solid fa-xmark" style="cursor: pointer; opacity: 0.7; transition: opacity 0.2s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.7'" onclick="this.parentElement.remove()" title="Dismiss"></i>
                </div>
            <?php endif; ?>

            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-error" style="background: rgba(239, 68, 68, 0.95); backdrop-filter: blur(8px); color: white; border-radius: 12px; padding: 1rem 1.5rem; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 10px 30px rgba(239, 68, 68, 0.2); pointer-events: auto;">
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <?= session()->getFlashdata('error') ?>
                    </div>
                    <i class="fa-solid fa-xmark" style="cursor: pointer; opacity: 0.7; transition: opacity 0.2s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.7'" onclick="this.parentElement.remove()" title="Dismiss"></i>
                </div>
            <?php endif; ?>
        </div>

        <div class="split-layout" style="grid-template-columns: 400px 1fr; gap: 2.5rem; height: calc(100vh - 150px);">
            <!-- Left Side: Simulator -->
            <div class="scroll-zone">
                <div class="card" style="cursor: default; margin-bottom: 1.5rem; transform: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); padding: 2rem;">
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem;">
                        <div class="icon-box" style="background: var(--primary); color: white;">
                            <i class="fa-solid fa-bolt"></i>
                        </div>
                        <h3 style="margin: 0;">Trigger Simulator</h3>
                    </div>

                    <form action="<?= base_url("tasks/execute/$task_id") ?>" method="POST" id="simForm">
                        <div style="display: grid; gap: 1.5rem;">
                            <?php if($task_id == 5): ?>
                                <div>
                                    <label>Student Name</label>
                                    <input type="text" name="name" placeholder="Full Name" required>
                                </div>
                                <div>
                                    <label>Email Prefix</label>
                                    <input type="text" name="email" placeholder="john_doe" required>
                                </div>
                            <?php else: ?>
                                <div>
                                    <label>Select Target Student</label>
                                    <select name="student_id" id="student_id_select" required>
                                        <?php foreach($students as $s): ?>
                                            <option value="<?= $s->id ?>"><?= $s->name ?> (ID: <?= $s->id ?>)</option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            <?php endif; ?>

                            <?php if($task_id == 1): ?>
                                <div>
                                    <label>Attendance (%)</label>
                                    <input type="number" name="percentage" placeholder="e.g. 74" required>
                                </div>
                            <?php elseif($task_id == 2): ?>
                                <div>
                                    <label>Due Amount</label>
                                    <input type="number" name="due_amount" placeholder="e.g. 25000" required>
                                </div>
                            <?php elseif($task_id == 7): ?>
                                <div>
                                    <label>Total Semesters Completed</label>
                                    <select name="sem_count" id="sem_selector" onchange="updateSemFields()" required>
                                        <?php for($s=1; $s<=8; $s++): ?>
                                            <option value="<?= $s ?>" <?= ($s == 1) ? 'selected' : '' ?>><?= $s ?> Semester<?= ($s>1)?'s':'' ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div id="sem_container" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                                    <?php for($i=1; $i<=8; $i++): ?>
                                        <div id="sem_field_<?= $i ?>" class="sem-input-group" style="<?= ($i > 1) ? 'display: none;' : '' ?>">
                                            <label>Sem <?= $i ?> GPA</label>
                                            <input type="number" step="0.01" min="0" max="10" name="marks_array[]" placeholder="0.0 - 10.0" <?= ($i == 1) ? 'required' : '' ?> oninput="if(this.value > 10) this.value = 10; if(this.value < 0) this.value = 0;">
                                        </div>
                                    <?php endfor; ?>
                                </div>
                                <script>
                                function updateSemFields() {
                                    const count = document.getElementById('sem_selector').value;
                                    const fields = document.querySelectorAll('.sem-input-group');
                                    fields.forEach((field, index) => {
                                        const input = field.querySelector('input');
                                        if (index < count) {
                                            field.style.display = 'block';
                                            input.required = true;
                                            input.disabled = false;
                                        } else {
                                            field.style.display = 'none';
                                            input.required = false;
                                            input.disabled = true;
                                        }
                                    });
                                }
                                </script>
                            <?php elseif($task_id == 3): ?>
                                <div>
                                    <label>Marks</label>
                                    <input type="number" name="marks" required>
                                </div>
                            <?php elseif($task_id == 4): ?>
                                <div><label>Update Name</label><input type="text" name="name" id="edit_name" required></div>
                                <div><label>Update Email</label><input type="email" name="email" id="edit_email" required></div>
                            <?php endif; ?>

                            <button type="submit" class="btn"><i class="fa-solid fa-play" style="margin-right: 0.5rem;"></i> Execute Trigger Action</button>
                        </div>
                    </form>
                </div>

                <?php if($task_id == 4): ?>
                    <div style="background: white; padding: 1.5rem; border-radius: 20px; border: 1px solid var(--glass-border); margin-bottom: 1.5rem;">
                        <h4 style="margin: 0 0 1rem 0;"><i class="fa-solid fa-users"></i> Student Directory (Click to Edit)</h4>
                        <div style="display: grid; gap: 0.5rem; max-height: 250px; overflow-y: auto;">
                            <?php foreach($students as $s): ?>
                                <div onclick="populateEdit('<?= $s->id ?>', '<?= addslashes($s->name) ?>', '<?= addslashes($s->email) ?>')" style="display: flex; justify-content: space-between; align-items: center; padding: 0.8rem; border-radius: 12px; background: rgba(99,102,241,0.03); cursor: pointer; border: 1px solid transparent; transition: 0.2s;" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='transparent'">
                                    <div>
                                        <div style="font-weight: 600; font-size: 0.9rem;"><?= $s->name ?></div>
                                        <div style="font-size: 0.8rem; color: var(--text-muted);"><?= $s->email ?></div>
                                    </div>
                                    <i class="fa-solid fa-pen-to-square" style="color: var(--primary);"></i>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
                
                <div style="background: rgba(99,102,241,0.05); padding: 1.5rem; border-radius: 20px; border: 1px dashed var(--primary);">
                    <h4 style="margin: 0; color: var(--primary); font-size: 1rem;"><i class="fa-solid fa-info-circle"></i> Demonstration Guide</h4>
                    <p style="font-size: 0.85rem; color: var(--text-muted); margin-top: 0.5rem; line-height: 1.5;">Fire database events from the left simulator. Observe how SQL triggers capture time-stamped details in the log on the right.</p>
                </div>
            </div>

            <!-- Right Side: Integrity Log -->
            <div class="scroll-zone">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div class="icon-box" style="background: var(--primary); color: white;">
                            <i class="fa-solid fa-database"></i>
                        </div>
                        <h3 style="margin: 0;"><?= ($task_id == 4) ? 'Audit Trail (Captured Change Log)' : 'Database Integrity Log' ?></h3>
                    </div>
                </div>

                <div class="table-container">
                    <table>
                        <?php if($task_id == 1): ?>
                            <thead><tr><th>Student</th><th>%</th><th>Status</th><th>Actions</th></tr></thead>
                            <tbody>
                                <?php foreach($results as $r): ?>
                                    <tr>
                                        <td><strong><?= $r->name ?></strong></td>
                                        <td><?= $r->percentage !== null ? $r->percentage.'%' : '<small style="color:var(--text-muted)">No Record</small>' ?></td>
                                        <td>
                                            <?php if($r->status): ?>
                                                <span class="badge badge-<?= strtolower($r->status) ?>"><?= $r->status ?></span>
                                            <?php else: ?>
                                                <span class="badge" style="background:#eee; color:#aaa;">N/A</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($r->attendance_id): ?>
                                                <a href="<?= base_url("tasks/quick-delete/attendance/".$r->attendance_id) ?>" style="color:#ef4444" title="Remove row from this table only"><i class="fa-solid fa-trash"></i></a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        <?php elseif($task_id == 2): ?>
                            <thead><tr><th>Student</th><th>Due</th><th>Risk</th><th>Actions</th></tr></thead>
                            <tbody>
                                <?php foreach($results as $r): ?>
                                    <tr>
                                        <td><strong><?= $r->name ?></strong></td>
                                        <td><?= $r->due_amount !== null ? '$'.number_format($r->due_amount) : '<small style="color:var(--text-muted)">-</small>' ?></td>
                                        <td>
                                            <?php if($r->risk_status): ?>
                                                <span class="badge badge-<?= strtolower(str_replace(' ', '-', $r->risk_status)) ?>"><?= $r->risk_status ?></span>
                                            <?php else: ?>
                                                <span class="badge" style="background:#eee; color:#aaa;">N/A</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($r->fee_id): ?>
                                                <a href="<?= base_url("tasks/quick-delete/fees/".$r->fee_id) ?>" style="color:#ef4444" title="Remove row from this table only"><i class="fa-solid fa-trash"></i></a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        <?php elseif($task_id == 3): ?>
                            <thead><tr><th>Student</th><th>Marks</th><th>Actions</th></tr></thead>
                            <tbody>
                                <?php foreach($results as $r): ?>
                                    <tr>
                                        <td><strong><?= $r->name ?></strong></td>
                                        <td><strong><?= $r->marks !== null ? $r->marks : '-' ?></strong></td>
                                        <td>
                                            <?php if($r->mark_id): ?>
                                                <a href="<?= base_url("tasks/quick-delete/marks/".$r->mark_id) ?>" style="color:#ef4444" title="Remove row from this table only"><i class="fa-solid fa-trash"></i></a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        <?php elseif($task_id == 4): ?>
                            <thead><tr><th>ID</th><th>Old Snapshot</th><th>New Data (Updated)</th><th>Logged At</th><th>Actions</th></tr></thead>
                            <tbody>
                                <?php if(empty($results)): ?>
                                    <tr><td colspan="5" style="text-align:center; padding: 2rem; color: var(--text-muted);">No audit trails. Edit a student to log changes.</td></tr>
                                <?php endif; ?>
                                <?php foreach($results as $r): ?>
                                    <tr>
                                        <td><span class="badge" style="background: rgba(99,102,241,0.1); color: var(--primary);">#<?= $r->student_id ?></span></td>
                                        <td>
                                            <div style="opacity: 0.6;"><strong><?= $r->old_name ?></strong></div>
                                            <div style="font-size: 0.8rem; opacity: 0.5;"><?= $r->old_email ?></div>
                                        </td>
                                        <td>
                                            <div style="color: var(--primary);"><strong><?= $r->new_name ?? '<small>Initial Record</small>' ?></strong></div>
                                            <div style="font-size: 0.8rem; color: var(--secondary);"><?= $r->new_email ?? '' ?></div>
                                        </td>
                                        <td>
                                            <div style="font-weight: 500;"><?= date('M d, Y', strtotime($r->updated_at)) ?></div>
                                            <div style="font-size: 0.8rem; color: var(--text-muted);"><?= date('h:i:s A', strtotime($r->updated_at)) ?></div>
                                        </td>
                                        <td>
                                            <a href="<?= base_url("tasks/quick-delete/student_audit/".$r->id) ?>" style="color:#ef4444" title="Delete ONLY this log entry"><i class="fa-solid fa-trash"></i></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        <?php elseif($task_id == 5): ?>
                            <thead><tr><th>Student</th><th>Mentor</th><th>Actions</th></tr></thead>
                            <tbody>
                                <?php foreach($results as $r): ?>
                                    <tr>
                                        <td><strong><?= $r->name ?></strong></td>
                                        <td>
                                            <?php if($r->mentor_id): ?>
                                                <span class="badge mentor-<?= $r->mentor_id ?>">Mentor #<?= $r->mentor_id ?></span>
                                            <?php else: ?>
                                                <small style="color:var(--text-muted)">Unassigned</small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($r->mentor_id): ?>
                                                <div style="display: flex; align-items: center; gap: 0.5rem;">
                                                    <a href="<?= base_url("tasks/quick-delete/mentor_allocation/".$r->student_id) ?>" style="color: #ef4444; font-size: 1.1rem;" title="Clear Assignment">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </a>
                                                    <form action="<?= base_url("tasks/update-mentor/".$r->student_id) ?>" method="POST" style="display: flex; gap: 0.3rem; align-items: center;">
                                                        <select name="mentor_id" style="padding: 2px 5px; font-size: 0.75rem; width: 100px; height: 28px; border-radius: 6px;">
                                                            <?php for($m=1; $m<=4; $m++): ?>
                                                                <option value="<?= $m ?>" <?= ($r->mentor_id == $m) ? 'selected' : '' ?>>Mentor #<?= $m ?></option>
                                                            <?php endfor; ?>
                                                        </select>
                                                        <button type="submit" style="background: var(--primary); color: white; border: none; padding: 2px 8px; border-radius: 6px; cursor: pointer; height: 28px;" title="Update Mentor">
                                                            <i class="fa-solid fa-check" style="font-size: 0.7rem;"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            <?php else: ?>
                                                <span style="color: var(--text-muted); font-size: 0.8rem;">Ready for Trigger</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        <?php elseif($task_id == 6): ?>
                            <thead><tr><th>Student Name</th><th>Total Debt</th><th>Status</th><th>Actions</th></tr></thead>
                            <tbody>
                                <?php foreach($results as $r): ?>
                                    <tr>
                                        <td><strong><?= $r->name ?></strong></td>
                                        <td>$<?= number_format($r->due_amount) ?></td>
                                        <td><?= ($r->due_amount > 0) ? '<span style="color:#ef4444"><i class="fa-solid fa-lock"></i> Locked</span>' : '<span style="color:#10b981"><i class="fa-solid fa-unlock-keyhole"></i> Unlocked</span>' ?></td>
                                        <td style="display: flex; gap: 0.5rem;">
                                            <?php if($r->due_amount > 0): ?>
                                                <a href="<?= base_url("tasks/quick-delete/fees/by-student/".$r->student_id) ?>" class="badge" style="background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid #10b981; text-decoration: none;" title="Clear pending fees">
                                                    <i class="fa-solid fa-check"></i> Clear Due
                                                </a>
                                            <?php else: ?>
                                                <span class="badge" style="background: rgba(16, 185, 129, 0.05); color: #10b981; border: 1px dashed #10b981;"> Account Settled</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        <?php elseif($task_id == 7): ?>
                            <thead><tr><th>Student</th><th>CGPA</th><th>Actions</th></tr></thead>
                            <tbody>
                                <?php foreach($results as $r): ?>
                                    <tr>
                                        <td><strong><?= $r->name ?></strong></td>
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                                <div style="width: 80px; height: 8px; background: #eee; border-radius: 10px; overflow: hidden; box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);">
                                                    <div style="width: <?= ($r->cgpa * 10) ?>%; height: 100%; background: linear-gradient(to right, var(--primary), var(--secondary));"></div>
                                                </div>
                                                <strong style="font-size: 1.1rem; color: var(--text-main);"><?= number_format($r->cgpa, 1) ?></strong>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="display: flex; gap: 0.5rem; align-items: center;">
                                                <a href="javascript:void(0)" onclick="document.getElementById('student_id_select').value = '<?= $r->id ?>'; window.scrollTo({top: 0, behavior: 'smooth'});" class="badge" style="background: rgba(99, 102, 241, 0.1); color: var(--primary); border: 1px solid var(--primary); text-decoration: none;" title="Select student to update marks">
                                                    <i class="fa-solid fa-pen"></i> Edit Marks
                                                </a>
                                                <?php if($r->cgpa > 0): ?>
                                                    <a href="<?= base_url("tasks/quick-delete/cgpa/".$r->id) ?>" class="badge" style="background: rgba(239, 68, 68, 0.05); color: #ef4444; border: 1px solid #ef4444; text-decoration: none;" title="Clear CGPA & Academic History">
                                                        <i class="fa-solid fa-eraser"></i> Clear CGPA
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
    function populateEdit(id, name, email) {
        document.getElementById('student_id_select').value = id;
        if(document.getElementById('edit_name')) document.getElementById('edit_name').value = name;
        if(document.getElementById('edit_email')) document.getElementById('edit_email').value = email;
        window.scrollTo({top: 0, behavior: 'smooth'});
    }

    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            alert.style.transition = 'opacity 1s ease-out, transform 1s ease-out';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-20px)';
            setTimeout(() => alert.remove(), 1000);
        });
    }, 5000);
    </script>
</body>
</html>
