<?php
declare(strict_types=1);

namespace RamLab\Http\Controllers\Admin;

use RamLab\Core\Request;
use RamLab\Core\Response;
use RamLab\Http\Controllers\Controller;

final class AuditController extends Controller
{
    public function index(Request $r): Response
    {
        $action = trim((string) $r->query('accion', ''));
        $sql = 'SELECT a.*, u.name AS user_name FROM audit_logs a LEFT JOIN users u ON u.id = a.user_id';
        $params = [];
        if ($action !== '') {
            $sql .= ' WHERE a.action = ?';
            $params[] = $action;
        }
        $logs = $this->db()->all($sql . ' ORDER BY a.id DESC LIMIT 300', $params);
        $actions = array_column($this->db()->all('SELECT DISTINCT action FROM audit_logs ORDER BY action'), 'action');
        return $this->view('admin/audit', ['logs' => $logs, 'actions' => $actions, 'current' => $action]);
    }
}
