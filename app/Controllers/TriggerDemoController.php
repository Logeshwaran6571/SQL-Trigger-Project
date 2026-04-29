<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class TriggerDemoController extends Controller
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function quickDelete($table, $id)
    {
        try {
            if ($table == 'fees' && strpos($this->request->getUri()->getPath(), 'by-student') !== false) {
                // Update due_amount to 0 instead of deleting, to keep student in the log as "Safe"
                $this->db->table('fees')->where('student_id', $id)->update(['due_amount' => 0]);
            } elseif ($table == 'mentor_allocation') {
                // Mentor allocation table uses student_id as PV, not id
                $this->db->table('mentor_allocation')->where('student_id', $id)->delete();
            } elseif ($table == 'cgpa') {
                // Clear marks and reset cgpa to 0
                $this->db->table('marks')->where('student_id', $id)->delete();
                $this->db->table('students')->where('id', $id)->update(['cgpa' => 0.00]);
                return redirect()->back()->with('success', 'Academic history cleared successfully.');
            } else {
                $this->db->table($table)->where('id', $id)->delete();
            }
            return redirect()->back()->with('success', 'Record cleared successfully.');
        } catch (\Exception $e) {
            // This will catch our SIGNAL SQLSTATE errors
            $msg = $e->getMessage();
            if (strpos($msg, 'SQLSTATE') !== false) {
                $msg = substr($msg, strpos($msg, ':') + 1);
            }
            return redirect()->back()->with('error', 'TRIGGER ERROR: ' . trim($msg));
        }
    }

    public function updateMentor($student_id)
    {
        $mentor_id = $this->request->getPost('mentor_id');
        
        // Check if allocation exists to upsert
        $exists = $this->db->table('mentor_allocation')->where('student_id', $student_id)->get()->getRow();
        if ($exists) {
            $this->db->table('mentor_allocation')->where('student_id', $student_id)->update(['mentor_id' => $mentor_id]);
        } else {
            $this->db->table('mentor_allocation')->insert(['student_id' => $student_id, 'mentor_id' => $mentor_id]);
        }
        
        return redirect()->back()->with('success', 'Mentor reassigned successfully.');
    }

    public function index()
    {
        $data = [
            'title' => 'SQL Triggers Dashboard',
            'tasks' => [
                1 => ['title' => 'Attendance Shortage', 'desc' => 'Auto-mark shortage if attendance < 75%'],
                2 => ['title' => 'Fee Due Alert', 'desc' => 'Mark "High Risk" if due amount > 20,000'],
                3 => ['title' => 'Invalid Marks Protection', 'desc' => 'Prevent entry of marks > 100'],
                4 => ['title' => 'Student Audit Log', 'desc' => 'Capture old values on student data change'],
                5 => ['title' => 'Auto Mentor Assignment', 'desc' => 'Assign default mentor to new students'],
                6 => ['title' => 'Pending Fee Check', 'desc' => 'Prevent deletion if fees are pending'],
                7 => ['title' => 'Auto CGPA Calculation', 'desc' => 'Recalculate CGPA when marks are added']
            ]
        ];
        return view('trigger_demo/index', $data);
    }

    public function view($id)
    {
        $data = $this->getTaskData($id);
        return view('trigger_demo/task_view', $data);
    }

    public function execute($id)
    {
        $post = $this->request->getPost();
        $message = '';
        $success = true;

        try {
            switch ($id) {
                case 1:
                    $exists = $this->db->table('attendance')->where('student_id', $post['student_id'])->get()->getRow();
                    if ($exists) {
                        $this->db->table('attendance')->where('student_id', $post['student_id'])->update(['percentage' => $post['percentage']]);
                    } else {
                        $this->db->table('attendance')->insert(['student_id' => $post['student_id'], 'percentage' => $post['percentage']]);
                    }
                    $message = 'Attendance recorded successfully.';
                    break;
                case 2:
                    $exists = $this->db->table('fees')->where('student_id', $post['student_id'])->get()->getRow();
                    if ($exists) {
                        $this->db->table('fees')->where('student_id', $post['student_id'])->update([
                            'due_amount' => $post['due_amount']
                        ]);
                    } else {
                        $this->db->table('fees')->insert([
                            'student_id' => $post['student_id'],
                            'total_fee' => 50000,
                            'paid_amount' => 0,
                            'due_amount' => $post['due_amount']
                        ]);
                    }
                    $message = 'Fee record updated successfully.';
                    break;
                case 3:
                    $exists = $this->db->table('marks')
                        ->where('student_id', $post['student_id'])
                        ->where('subject_id', 1)
                        ->get()->getRow();
                    if ($exists) {
                        $this->db->table('marks')
                            ->where('id', $exists->id)
                            ->update(['marks' => $post['marks']]);
                    } else {
                        $this->db->table('marks')->insert([
                            'student_id' => $post['student_id'],
                            'subject_id' => 1,
                            'marks' => $post['marks']
                        ]);
                    }
                    $message = 'Marks updated successfully.';
                    break;
                case 4:
                    $this->db->table('students')->where('id', $post['student_id'])->update([
                        'name' => $post['name'],
                        'email' => $post['email']
                    ]);
                    $message = 'Student updated. Check Audit Log below.';
                    break;
                case 5:
                    $this->db->table('students')->insert([
                        'name' => $post['name'],
                        'email' => $post['email'] . '@example.com',
                        'cgpa' => 0.00
                    ]);
                    $message = 'New student added. Mentor assigned automatically.';
                    break;
                case 6:
                    // First, try to perform a dummy delete to trigger the SQL error
                    $check = $this->db->table('fees')->where('student_id', $post['student_id'])->where('due_amount >', 0)->get()->getRow();
                    if ($check) {
                        // This WILL trigger our SQL trigger trg_student_prevent_delete
                        $this->db->table('students')->where('id', $post['student_id'])->delete();
                    } else {
                        // If safe (0 debt), we ONLY clear their fees to remove them from THIS view
                        $this->db->table('fees')->where('student_id', $post['student_id'])->delete();
                        $message = 'Student debt cleared. They are now removed from this specific log but kept in the system.';
                    }
                    break;
                case 7:
                    $marks = $post['marks_array']; // Array of semester GPAs
                    
                    // Clear existing marks for this student to recalculate fresh CGPA
                    $this->db->table('marks')->where('student_id', $post['student_id'])->delete();
                    
                    foreach ($marks as $index => $mark_val) {
                        if($mark_val !== '') { // Only insert non-empty (visible) fields
                            $this->db->table('marks')->insert([
                                'student_id' => $post['student_id'],
                                'subject_id' => $index + 1, // Using subject_id as Semester ID
                                'marks' => $mark_val
                            ]);
                        }
                    }
                    $message = 'Semester GPAs recorded. Cumulative CGPA updated automatically via Trigger.';
                    break;
            }
        } catch (\Exception $e) {
            $success = false;
            $message = 'TRIGGER ERROR: ' . $e->getMessage();
        }

        return redirect()->to("/tasks/$id")->with($success ? 'success' : 'error', $message);
    }

    private function getTaskData($id)
    {
        $tasks = [
            1 => ['title' => 'Attendance Shortage', 'target' => 'attendance_status'],
            2 => ['title' => 'Fee Due Alert', 'target' => 'fees'],
            3 => ['title' => 'Invalid Marks Protection', 'target' => 'marks'],
            4 => ['title' => 'Student Audit Log', 'target' => 'student_audit'],
            5 => ['title' => 'Auto Mentor Assignment', 'target' => 'mentor_allocation'],
            6 => ['title' => 'Pending Fee Check', 'target' => 'students'],
            7 => ['title' => 'Auto CGPA Calculation', 'target' => 'students']
        ];

        $data = [
            'task_id' => $id,
            'title' => $tasks[$id]['title'],
            'students' => $this->db->table('students')->get()->getResult(),
        ];

        // Fetch display data based on task
        switch ($id) {
            case 1:
                $data['results'] = $this->db->table('students s')
                    ->select('s.name, a.percentage, ads.status, a.id as attendance_id, s.id as student_id, a.updated_at')
                    ->join('attendance a', 'a.student_id = s.id', 'left')
                    ->join('attendance_status ads', 'ads.student_id = s.id', 'left')
                    ->get()->getResult();
                break;
            case 2:
                $data['results'] = $this->db->table('students s')
                    ->select('s.name, f.due_amount, f.risk_status, f.id as fee_id, s.id as student_id, f.updated_at')
                    ->join('fees f', 'f.student_id = s.id', 'left')
                    ->groupBy('s.id')
                    ->get()->getResult();
                break;
            case 3:
                $data['results'] = $this->db->table('students s')
                    ->select('s.name, m.marks, m.subject_id, m.id as mark_id, s.id as student_id, m.risk_status, m.updated_at')
                    ->join('marks m', 'm.student_id = s.id', 'left')
                    ->groupBy('s.id, m.subject_id')
                    ->orderBy('s.id', 'DESC')
                    ->get()->getResult();
                break;
            case 4:
                $data['results'] = $this->db->table('student_audit')->orderBy('id', 'DESC')->get()->getResult();
                break;
            case 5:
                $data['results'] = $this->db->table('students s')
                    ->select('s.name, ma.mentor_id, s.id as student_id')
                    ->join('mentor_allocation ma', 'ma.student_id = s.id', 'left')
                    ->orderBy('s.name', 'ASC')
                    ->get()->getResult();
                break;
            case 6:
                $data['results'] = $this->db->table('students s')
                    ->select('s.name, SUM(f.due_amount) as due_amount, s.id as student_id')
                    ->join('fees f', 'f.student_id = s.id', 'inner')
                    ->groupBy('s.id')
                    ->get()->getResult();
                break;
            case 7:
                $data['results'] = $this->db->table('students')->orderBy('id', 'DESC')->get()->getResult();
                break;
        }

        return $data;
    }
}
