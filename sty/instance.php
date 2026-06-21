<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../php/open172db.php';
$source=$_GET['source']??"index.php";

// 根据来源页面设置权限的字典
switch ($source) {
    case '运镜版':
        $permission = 6;
        break;
    
    case '03ti2v.php':
        $permission = 5;
        break;
    case '02custom.php':
        $permission = 4;
        break;

    case '01advance.php':
        $permission = 3;
        break;

    case '00standard.php':
        $permission = 2;
        break;
    default:
        $permission = 0;
        break;
}
// 检查用户是否已经登录
if (!isset($_SESSION['authenticated']) || $_SESSION['authenticated'] !== true) {
    header("Location: login.php");
    exit;
}
include 'sqls.php';
// 处理插入请求
if (isset($_POST['action']) && $_POST['action'] === 'insert') {
    header('Content-Type: application/json; charset=UTF-8');
    $result = insertInstance($pdo);
    if ($result['success']) {
        echo json_encode(['status' => 'success', 'instanceNo' => $result['instanceNo']]);
    } else {
        echo json_encode(['status' => 'error', 'message' => $result['error']]);
    }
    exit;
}

// 处理更新请求
if (isset($_POST['action']) && $_POST['action'] === 'update') {
    header('Content-Type: application/json; charset=UTF-8');
    $instanceNo = $_POST['instanceNo'] ?? '';
    $permissions = $_POST['permissions'] ?? 0;
    $times = $_POST['times'] ?? 0;
    
    $result = updateInstance($pdo, $instanceNo, $permissions, $times);
    if ($result['success']) {
        echo json_encode(['status' => 'success', 'message' => $result['message']]);
    } else {
        echo json_encode(['status' => 'error', 'message' => $result['error']]);
    }
    exit;
}

// 处理选择实例请求
if (isset($_POST['action']) && $_POST['action'] === 'select') {
    header('Content-Type: application/json; charset=UTF-8');
    $instanceNo = $_POST['instanceNo'] ?? '';
    $_SESSION['instance'] = $instanceNo;
    
    // 查询实例的permissions值
    try {
        $sql = "SELECT permissions FROM instance_sty WHERE instanceNo = ? AND uid = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$instanceNo, $_SESSION['username']]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($result) {
            $_SESSION['permission'] = $result['permissions'];
        }
    } catch (PDOException $e) {
        // 查询失败不影响主流程
    }
    
    echo json_encode(['status' => 'success', 'instanceNo' => $instanceNo]);
    exit;
}

// 获取 instance 表的所有数据
$instanceData = getInstanceData($pdo);
header('Content-Type: text/html; charset=UTF-8');
include("header.php");
?>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }
        h1 {
            color: #3f382e;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #3f382e;
            color: white;
            font-weight: bold;
        }
        tr:hover {
            background-color: #f9f9f9;
        }
        .no-data {
            text-align: center;
            padding: 40px;
            color: #666;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 20px;
            background: #3f382e;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .back-link:hover {
            background: #2d2d2d;
        }
    </style>
 <div class="section white1">

    <h1><?php 
    if (isset($_SESSION['instance'])) {
        echo "当前实例：" . $_SESSION['instance']; 
    } else {
        echo "请选择实例";
    }
    ?></h1>
    <div style="text-align: center; margin-bottom: 20px;">
        <button onclick="insertNewInstance()" style="padding: 12px 24px; background: #4a8ef0; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; margin-right: 10px;">插入新实例</button>
        <button onclick="showUpdateForm()" style="padding: 12px 24px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">更新实例</button>
    </div>
    
    <div id="updateForm" style="display: none; max-width: 500px; margin: 20px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        <h3 style="text-align: center; color: #3f382e; margin-bottom: 20px;">更新实例</h3>
        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px; color: #666;">实例编号：</label>
            <select id="updateInstanceNo" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box;">
                <option value="">请选择实例编号</option>
                <?php foreach ($instanceData as $row): ?>
                    <option value="<?php echo htmlspecialchars($row['instanceNo']); ?>">
                        <?php echo htmlspecialchars($row['instanceNo']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px; color: #666;">权限值：</label>
            <input type="number" id="updatePermissions" placeholder="请输入权限值" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box;">
        </div>
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; color: #666;">减少次数：</label>
            <input type="number" id="updateTimes" placeholder="请输入要减少的次数" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box;">
        </div>
        <div style="text-align: center;">
            <button onclick="updateInstance()" style="padding: 10px 30px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; margin-right: 10px;">更新</button>
            <button onclick="hideUpdateForm()" style="padding: 10px 30px; background: #6c757d; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">取消</button>
        </div>
    </div>
    
    <?php if (empty($instanceData)): ?>
        <div class="no-data">
            <p>暂无数据</p>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>选择</th>
                    <th>用户账号</th>
                    <th>实例号码</th>
                    <th>权限级别</th>
                    <th>实例名称</th>
                    <th>生成次数</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($instanceData as $row): ?>
                    <tr>
                        <td style="text-align: center;">
                            <input type="radio" name="instanceSelect" value="<?php echo htmlspecialchars($row['instanceNo']); ?>" data-times="<?php echo htmlspecialchars($row['times']); ?>" data-permissions="<?php echo htmlspecialchars($row['permissions']); ?>">
                        </td>
                        <td><?php echo htmlspecialchars($row['uid']); ?></td>
                        <td><?php echo htmlspecialchars($row['instanceNo']); ?></td>
                        <td><?php echo htmlspecialchars($row['permissions']); ?></td>
                        <td><?php 
                            $permissionsText = $row['permissions'];
                            if ($permissionsText >= 6) {
                                echo '运镜视频生成实例';
                            } elseif  ($permissionsText == 5) {
                                echo '智能广告生成实例';
                            } elseif ($permissionsText == 4) {
                                echo '定制版拟真营销员';
                            } elseif ($permissionsText == 3) {
                                echo '高级版拟真营销员';
                            } elseif ($permissionsText == 2) {
                                echo '基础版拟真营销员';
                            } else {
                                echo '体验账号';
                            }
                        ?></td>
                        <td><?php echo htmlspecialchars($row['times']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div style="text-align: center; margin-top: 20px;">
            <button onclick="confirmSelectInstance()" style="padding: 12px 30px; background: #4a8ef0; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">选择实例</button>
        </div>
        <p style="text-align: center; margin-top: 20px; color: #666;">
            共 <?php echo count($instanceData); ?> 条记录
        </p>
    <?php endif; 
    include("footer.php");
    ?>
</div>

<script>
function insertNewInstance() {
    if (!confirm('确认插入新实例吗？')) {
        return;
    }
    
    fetch('instance.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=insert'
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert('插入成功！实例编号：' + data.instanceNo);
            location.reload();
        } else {
            alert('插入失败：' + data.message);
        }
    })
    .catch(error => {
        alert('请求失败：' + error.message);
    });
}

function showUpdateForm() {
    document.getElementById('updateForm').style.display = 'block';
}

function hideUpdateForm() {
    document.getElementById('updateForm').style.display = 'none';
}

function confirmSelectInstance() {
    const selectedRadio = document.querySelector('input[name="instanceSelect"]:checked');
    if (!selectedRadio) {
        alert('请先选择一个实例');
        return;
    }
    
    const instanceNo = selectedRadio.value;
    const times = selectedRadio.getAttribute('data-times');
    const permissions =  selectedRadio.getAttribute('data-permissions');
    const requiredPermission = <?php echo $permission; ?>;
    
    if (permissions < requiredPermission) {
        alert('实例权限不足');
        return;
    }
    
    if (times < 1) {
        alert('生成次数不足');
        return;
    }
    
    const formData = new URLSearchParams();
    formData.append('action', 'select');
    formData.append('instanceNo', instanceNo);
    formData.append('times', times);
    formData.append('permissions', permissions);
    
    fetch('instance.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: formData.toString()
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            window.location.href = '<?php echo $source; ?>';
        } else {
            alert('选择失败：' + data.message);
        }
    })
    .catch(error => {
        alert('请求失败：' + error.message);
    });
}

function updateInstance() {
    const instanceNo = document.getElementById('updateInstanceNo').value.trim();
    let permissions = document.getElementById('updatePermissions').value.trim();
    let times = document.getElementById('updateTimes').value.trim();
    
    if (!instanceNo) {
        alert('请选择实例编号');
        return;
    }
    
    if (!permissions) {
        permissions = '3';
    }
    
    if (!times) {
        times = '0';
    }
    
    if (!confirm('确认更新实例吗？\n实例编号：' + instanceNo + '\n权限值：' + permissions + '\n减少次数：' + times)) {
        return;
    }
    
    const formData = new URLSearchParams();
    formData.append('action', 'update');
    formData.append('instanceNo', instanceNo);
    formData.append('permissions', permissions);
    formData.append('times', times);
    
    fetch('instance.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: formData.toString()
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert('更新成功！');
            hideUpdateForm();
            location.reload();
        } else {
            alert('更新失败：' + data.message);
        }
    })
    .catch(error => {
        alert('请求失败：' + error.message);
    });
}
</script>
