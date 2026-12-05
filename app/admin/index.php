
<?php 
require_once '../../config/config.php';
require_once '../../functions/csv.php';

requireRole('admin');

$section = $_GET['section'] ?? 'activity-logs';
$action = $_GET['action'] ?? '';


// QUERY #3 get all activity logs 

$stmt = $pdo->query("
SELECT * 
FROM activity_logs
ORDER BY activity_log_created_at DESC"
);

$activities = $stmt->fetchAll(PDO::FETCH_ASSOC);


// QUERY #4 - Get User Sessions
if ($section === 'user-sessions') {

    $stmt = $pdo->query("
        SELECT
            user_sessions.*,
            users.user_email
        FROM user_sessions
        INNER JOIN users
            ON user_sessions.user_id = users.user_id
        ORDER BY user_sessions.session_start DESC
    ");

    $sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);
}


// export activity logs
if($action == 'export'){
    if($section == 'activity-logs'){
        $stmt = $pdo->query("
        SELECT 
            activity_log_id,
            user_id,
            user_email,
            activity_log_action,
            activity_log_status,
            activity_log_ip_address,
            activity_log_user_agent,
            activity_log_created_at
        FROM activity_logs
        ORDER BY activity_log_created_at DESC
        ");
        $activities = $stmt->fetchAll(PDO::FETCH_ASSOC);

        logActivity(
            $pdo,
            $_SESSION['user_id'],
            $_SESSION['user_email'],
            'export_activity_logs',
            'success'
        );

        exportCsv(
            'activity_logs',
            [
                'Record ID', 'User ID', 'User Email', 'Action', 'Status', 'IP Address', 'User Agent', 'Date & Time',

            ],
            $activities
        
        );
        
    }
}

    // Export User Sessions
    if($action == 'export'){
    if ($section == 'user-sessions') {

        $stmt = $pdo->query("
            SELECT
                session_id,
                user_id,
                session_start,
                session_end,
                session_duration
            FROM user_sessions
            ORDER BY session_start DESC
        ");

        $sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

        logActivity(
            $pdo,
            $_SESSION['user_id'],
            $_SESSION['user_email'],
            'export_user_sessions',
            'success'
        );

        exportCsv(
            'user_sessions',
            [
                'Session ID',
                'User ID',
                'Session Start',
                'Session End',
                'Duration'
            ],
            $sessions
        );
    }
    }



?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Titit's Crispy Lechon</title>
</head>
<body>
    <h1>Hello Admin!</h1>
    <a href="../auth/signout.php">Sign Out</a>
    &nbsp;&nbsp;&nbsp;
    <a href="index.php?section=activity-logs"> Activity Logs</a>
    &nbsp;&nbsp;&nbsp;
    <a href="index.php?section=user-sessions"> User Sessions</a>

      
<?php if($section==='activity-logs'):?>
    <h4>Activity logs
        <a href="index.php?section=activity-logs&amp;action=export">Export CSV</a>
    </h4>

    <table border="1">
        <thead>
            <tr>
            <th>ID</th>
            <th>User ID </th>
            <th>Email</th>
            <th>Action</th>
            <th>Status</th>
            <th>IP Address</th>
            <th>User Agent</th>
            <th>Timestamp</th>
</tr>
</thead>
<tbody>
    <?php foreach($activities as $activity): ?>
        <tr> 
<td> 
    <?= htmlspecialchars(
        $activity['activity_log_id']) ?>
</td>

<td> 
    <?= htmlspecialchars(
        $activity['user_id']) ?>
</td>

<td> 
    <?= htmlspecialchars(
        $activity['user_email']) ?>
</td>
<td> 
    <?= htmlspecialchars(
        $activity['activity_log_action']) ?>
</td>

<td> 
    <?= htmlspecialchars(
        $activity['activity_log_status']) ?>
</td>
<td> 
    <?= htmlspecialchars(
        $activity['activity_log_ip_address']) ?>
</td>

<td> 
    <?= htmlspecialchars(
        $activity['activity_log_user_agent']) ?>
</td>
<td> 
    <?= htmlspecialchars(
        $activity['activity_log_created_at']) ?>
</td>


        </tr>
        <?php endforeach; ?>
   </tbody>
    </table>
    <?php endif; ?>


    <?php if ($section === 'user-sessions'): ?>

 <h4>
    User Sessions
    <a href="index.php?section=user-sessions&amp;action=export">
        Export CSV</a>
</h4>

    <table border="1">
        <thead>
            <tr>
                <th>Session ID</th>
                <th>User ID</th>
                <th>Email</th>
                <th>Session Start</th>
                <th>Session End</th>
                <th>Duration</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($sessions as $session): ?>
                <tr>
                    <td><?= htmlspecialchars($session['session_id']) ?></td>
                    <td><?= htmlspecialchars($session['user_id']) ?></td>
                    <td><?= htmlspecialchars($session['user_email']) ?></td>
                    <td><?= htmlspecialchars($session['session_start']) ?></td>
                    <td><?= htmlspecialchars($session['session_end'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($session['session_duration'] ?? 'N/A') ?></td>
                    <td>
                        <?= $session['session_end'] === null ? 'Active' : 'Ended' ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<?php endif; ?>
</body>
</html>