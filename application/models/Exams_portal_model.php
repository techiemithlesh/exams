<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Exams build: data for the redesigned student screens (dashboard and later screens).
 * Reads the same tables and rules as the old student pages, so both show the same exams.
 */
class Exams_portal_model extends CI_Model
{
    private $enroll = null;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('onlineexam_model');
    }

    /** Current student's enroll row (class, section, branch). */
    public function enroll()
    {
        if ($this->enroll === null) {
            $this->enroll = $this->db->where('id', $this->session->userdata('enrollID'))->get('enroll')->row();
        }
        return $this->enroll;
    }

    /** Name, register no, class, section, branch and session for the dashboard header. */
    public function profile()
    {
        $enroll = $this->enroll();
        $this->db->select('s.first_name, s.last_name, s.register_no, s.photo, c.name as class_name, se.name as section_name, b.name as branch_name, y.school_year');
        $this->db->from('student as s');
        $this->db->join('class as c', 'c.id = ' . (int) $enroll->class_id, 'left');
        $this->db->join('section as se', 'se.id = ' . (int) $enroll->section_id, 'left');
        $this->db->join('branch as b', 'b.id = ' . (int) $enroll->branch_id, 'left');
        $this->db->join('schoolyear as y', 'y.id = ' . (int) $enroll->session_id, 'left');
        $this->db->where('s.id', $enroll->student_id);
        $row = $this->db->get()->row_array();
        $row['name'] = trim($row['first_name'] . ' ' . trim($row['last_name'], ' .'));
        return $row;
    }

    /** Branch ids that may hold exams for this student (own branch + exams assigned to it). */
    private function examScopeSql()
    {
        $branchID = (int) get_loggedin_branch_id();
        $ids = array_column($this->db->select('exam_id')->where('branch_id', $branchID)->get('exam_assignment')->result_array(), 'exam_id');
        $ids = array_map('intval', $ids);
        return "(oe.created_by_branch = $branchID" . ($ids ? ' OR oe.id IN (' . implode(',', $ids) . ')' : '') . ')';
    }

    private function inSection($sectionJson)
    {
        $sectionID = $this->enroll()->section_id;
        $list = json_decode($sectionJson, true);
        return (is_array($list) && in_array($sectionID, $list)) || $sectionJson == $sectionID;
    }

    /**
     * Published online exams for the student's class and section.
     * $live = 0 for normal online exams, 1 for live (hosted) exams.
     * Each row gets `state`: live | upcoming | submitted | result | closed.
     */
    public function exams($live = 0)
    {
        $enroll = $this->enroll();
        $studentID = (int) get_loggedin_user_id();
        $sql = "SELECT oe.*,
                    (SELECT COUNT(id) FROM questions_manage WHERE onlineexam_id = oe.id) AS questions_qty,
                    (SELECT COUNT(id) FROM online_exam_payment WHERE exam_id = oe.id AND student_id = $studentID) AS payment_status,
                    (SELECT COUNT(id) FROM online_exam_submitted WHERE online_exam_id = oe.id AND student_id = $studentID) AS submitted,
                    (SELECT es.status FROM exam_sessions es WHERE es.exam_id = oe.id AND es.status IN ('active','waiting','starting') ORDER BY es.id DESC LIMIT 1) AS session_status,
                    (SELECT es.session_code FROM exam_sessions es WHERE es.exam_id = oe.id AND es.status IN ('active','waiting','starting') ORDER BY es.id DESC LIMIT 1) AS session_code
                FROM online_exam oe
                WHERE oe.publish_status = 1 AND oe.is_live = " . ($live ? 1 : 0) . "
                  AND oe.class_id = " . $this->db->escape($enroll->class_id) . "
                  AND " . $this->examScopeSql() . "
                ORDER BY oe.exam_start ASC";
        if ($live) {
            $sql = str_replace('WHERE oe.publish_status', 'WHERE oe.session_id = ' . (int) get_session_id() . ' AND oe.publish_status', $sql);
        }
        $now = time();
        $out = array();
        foreach ($this->db->query($sql)->result_array() as $row) {
            if (!$this->inSection($row['section_id'])) {
                continue;
            }
            $start = strtotime($row['exam_start']);
            $end = strtotime($row['exam_end']);
            if ($live) {
                // Live exams are "live" while the host runs a session, otherwise scheduled by date.
                if (!empty($row['session_status'])) {
                    $state = 'live';
                } elseif ($start > $now) {
                    $state = 'upcoming';
                } else {
                    $state = 'closed';
                }
            } elseif ($row['submitted']) {
                $state = $row['publish_result'] == 1 ? 'result' : 'submitted';
            } elseif ($start <= $now && $now <= $end) {
                $state = 'live';
            } elseif ($start > $now) {
                $state = 'upcoming';
            } else {
                $state = 'closed';
            }
            $row['state'] = $state;
            $row['subject_names'] = $this->onlineexam_model->getSubjectDetails($row['subject_id']);
            $out[] = $row;
        }
        return $out;
    }

    /** Offline (paper) exam timetable rows from today on. */
    public function offlineSchedule()
    {
        $enroll = $this->enroll();
        $this->db->select('t.exam_date, t.time_start, t.time_end, e.name as exam_name, sub.name as subject_name');
        $this->db->from('timetable_exam as t');
        $this->db->join('exam as e', 'e.id = t.exam_id', 'left');
        $this->db->join('subject as sub', 'sub.id = t.subject_id', 'left');
        $this->db->where(array(
            't.class_id' => $enroll->class_id,
            't.section_id' => $enroll->section_id,
            't.session_id' => get_session_id(),
            't.exam_date >=' => date('Y-m-d'),
        ));
        $this->db->order_by('t.exam_date', 'ASC');
        $rows = $this->db->get()->result_array();
        foreach ($rows as &$r) {
            $r['ts'] = strtotime($r['exam_date'] . ' ' . $r['time_start']) ?: strtotime($r['exam_date']);
        }
        usort($rows, function ($a, $b) {
            return $a['ts'] - $b['ts'];
        });
        return $rows;
    }

    /** Published online exam results, newest first: title, obtained, total. */
    public function results($limit = 0)
    {
        $studentID = (int) get_loggedin_user_id();
        $this->db->select('oe.id, oe.title, s.created_at');
        $this->db->from('online_exam_submitted as s');
        $this->db->join('online_exam as oe', 'oe.id = s.online_exam_id');
        $this->db->where(array('s.student_id' => $studentID, 'oe.publish_result' => 1));
        $this->db->order_by('s.created_at', 'DESC');
        if ($limit) {
            $this->db->limit($limit);
        }
        $out = array();
        foreach ($this->db->get()->result_array() as $row) {
            $r = $this->onlineexam_model->examResult($row['id'], $studentID);
            if ($r['total_marks'] <= 0) {
                continue;
            }
            $obtained = max(0, $r['total_obtain_marks'] - $r['total_neg_marks']);
            $out[] = array(
                'title' => $row['title'],
                'obtained' => $obtained,
                'total' => $r['total_marks'],
                'percent' => round($obtained * 100 / $r['total_marks']),
            );
        }
        return $out;
    }

    /** Latest notifications for this student, and the unread count. */
    public function notifications($limit = 5)
    {
        $where = array('to_user_id' => get_loggedin_user_id(), 'to_user_type' => 7);
        $rows = $this->db->where($where)->order_by('id', 'DESC')->limit($limit)->get('notifications')->result_array();
        $unread = $this->db->where($where)->where('is_read', 0)->count_all_results('notifications');
        return array('rows' => $rows, 'unread' => $unread);
    }
}
