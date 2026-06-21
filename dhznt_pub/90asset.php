<?php
include('auth.php');
include("header.php");
include '../php/open172db.php';

// 从数据库查询用户的文件
function getFilesByOwner($pdo, $owner) {
    try {
        $sql = "SELECT file,workflow,type,Orientation FROM gen WHERE userid = ? ORDER BY pdid DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$owner]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "查询数据库时出错: " . $e->getMessage();
        return [];
    }
}

// 获取用户ID和文件
$id = $_SESSION['username'];
$userFiles = getFilesByOwner($pdo, $id);

// 分类文件
$imageFiles = []; // 总图片数组
$horizontalImages = []; // 横向图片 (Orientation=1)
$verticalImages = []; // 竖向图片 (Orientation=2)
$squareImages = []; // 正方形图片 (Orientation=3)
$videoFiles = [];
$audioFiles = [];
$otherFiles = [];

$imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
$videoExtensions = ['mp4', 'avi', 'mov', 'wmv', 'flv', 'webm'];
$audioExtensions = ['mp3', 'wav', 'ogg', 'flac', 'aac'];

foreach ($userFiles as $file) {
    $type = strtolower($file['type']);
    
    if (in_array($type, $imageExtensions)) {
        $imageFiles[] = $file;
        
        // 根据Orientation值进一步分类图片
        $orientation = isset($file['Orientation']) ? $file['Orientation'] : 3; // 默认正方形
        switch ($orientation) {
            case 1:
                $horizontalImages[] = $file;
                break;
            case 2:
                $verticalImages[] = $file;
                break;
            case 3:
                $squareImages[] = $file;
                break;
        }
    } elseif (in_array($type, $videoExtensions)) {
        $videoFiles[] = $file;
    } elseif (in_array($type, $audioExtensions)) {
        $audioFiles[] = $file;
    } else {
        $otherFiles[] = $file;
    }
}
?>

<!-- 文件展示部分 - 使用纯HTML结构 -->
<div class="section white1" style="padding-bottom: 10vh;">
    <div class="container">
        <div class="title-container">
            <h2>我的作品</h2>
            <div class="line" style="background-color: #010101;"></div>
        </div>
        
        <!-- 图片文件部分 - 按Orientation分类展示 -->
        <?php if (!empty($imageFiles)): ?>
        <div class="file-category">
            <h3><i class="fa fa-image"></i> 图片</h3>
            
            <!-- 横向图片 -->
            <?php if (!empty($horizontalImages)): ?>
            <div class="orientation-category">

                <div class="row">
                    <?php foreach ($horizontalImages as $file): ?>
                    <?php 
                        $fileType = htmlspecialchars($file['type']);
                        $fileName = htmlspecialchars($file['file']) . '.' . $fileType;
                        
                        // 根据workflow字段设置不同的文件路径格式
                        if ($file['workflow'] === 'flux') {
                            $filePath = "../output/output/" . htmlspecialchars($file['file']) . "_00001_." . $fileType;
                        } else {
                            $filePath = "../output/output/" . $fileName;
                        }
                    ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 post-item">
                        <div class="main" style="height: 200px; background-color: #f9f9f9; display: flex; align-items: center; justify-content: center; border-radius: 6px; overflow: hidden;">
                            <a href="<?php echo $filePath; ?>" class="link-item" title="<?php echo $fileName; ?>" target="_blank">
                                <img src="<?php echo $filePath; ?>" alt="<?php echo $fileName; ?>" style="max-width: 100%; max-height: 100%; object-fit: cover; transition: transform 0.3s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                                <div class="title" style="bottom: 10px; background: rgba(255,255,255,0.8); padding: 5px 10px; border-radius: 4px; left: 0; right: 0;">
                                    <p style="font-size: 12px; color: #010101; margin: 0; word-break: break-all; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?php echo $fileName; ?></p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- 竖向图片 -->
            <?php if (!empty($verticalImages)): ?>
            <div class="orientation-category">
                    <div class="row">
                    <?php foreach ($verticalImages as $file): ?>
                    <?php 
                        $fileType = htmlspecialchars($file['type']);
                        $fileName = htmlspecialchars($file['file']) . '.' . $fileType;
                        
                        // 根据workflow字段设置不同的文件路径格式
                        if ($file['workflow'] === 'flux') {
                            $filePath = "../output/output/" . htmlspecialchars($file['file']) . "_00001_." . $fileType;
                        } else {
                            $filePath = "../output/output/" . $fileName;
                        }
                    ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 post-item">
                        <!-- 为竖向图片创建专门的容器样式 -->
                        <div class="vertical-image-container" style="height: 350px; background-color: #f9f9f9; display: flex; align-items: center; justify-content: center; border-radius: 6px; overflow: hidden;">
                            <a href="<?php echo $filePath; ?>" class="link-item" title="<?php echo $fileName; ?>" target="_blank">
                                <img src="<?php echo $filePath; ?>" alt="<?php echo $fileName; ?>" style="max-width: 90%; max-height: 90%; object-fit: contain; transition: transform 0.3s ease;" onmouseover="this.style.transform='scale(1.03)'" onmouseout="this.style.transform='scale(1)'">
                                <div class="title" style="bottom: 10px; background: rgba(255,255,255,0.8); padding: 5px 10px; border-radius: 4px; left: 0; right: 0;">
                                    <p style="font-size: 12px; color: #010101; margin: 0; word-break: break-all; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?php echo $fileName; ?></p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- 正方形图片 -->
            <?php if (!empty($squareImages)): ?>
            <div class="orientation-category">
                <div class="row">
                    <?php foreach ($squareImages as $file): ?>
                    <?php 
                        $fileType = htmlspecialchars($file['type']);
                        $fileName = htmlspecialchars($file['file']) . '.' . $fileType;
                        
                        // 根据workflow字段设置不同的文件路径格式
                        if ($file['workflow'] === 'flux') {
                            $filePath = "../output/output/" . htmlspecialchars($file['file']) . "_00001_." . $fileType;
                        } else {
                            $filePath = "../output/output/" . $fileName;
                        }
                    ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 post-item" style="padding-right: 2px;">
                        <div class="main" style="height: 200px; background-color: #f9f9f9; display: flex; align-items: center; justify-content: center; border-radius: 6px; overflow: hidden;">
                            <a href="<?php echo $filePath; ?>" class="link-item" title="<?php echo $fileName; ?>" target="_blank">
                                <img src="<?php echo $filePath; ?>" alt="<?php echo $fileName; ?>" style="max-width: 100%; max-height: 100%; object-fit: cover; transition: transform 0.3s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                                <div class="title" style="bottom: 10px; background: rgba(255,255,255,0.8); padding: 5px 10px; border-radius: 4px; left: 0; right: 0;">
                                    <p style="font-size: 12px; color: #010101; margin: 0; word-break: break-all; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?php echo $fileName; ?></p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        
        <!-- 视频文件部分 (保持不变) -->
        <?php if (!empty($videoFiles)): ?>
        <div class="file-category" style="margin-top: 40px;">
            <h3><i class="fa fa-video-camera"></i> 视频</h3>
            <div class="row">
                <?php foreach ($videoFiles as $file): ?>
                <?php 
                    $fileName = htmlspecialchars($file['file']) . '.' . htmlspecialchars($file['type']);
                    $filePath = "../output/output/" . $fileName;
                ?>
                <div class="col-lg-3 col-md-4 col-sm-6 post-item">
                    <div class="video-container" style="height: 200px;">
                        <a href="<?php echo $filePath; ?>" class="link-item" title="<?php echo $fileName; ?>" target="_blank">
                            <i class="fa fa-file-video-o" style="font-size: 48px; color: #fff;"></i>
                            <div class="title" style="bottom: 10px; color: #fff;">
                                <p style="font-size: 12px; margin: 0; word-break: break-all; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?php echo $fileName; ?></p>
                            </div>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- 音频文件部分 (保持不变) -->
        <?php if (!empty($audioFiles)): ?>
        <div class="file-category" style="margin-top: 40px;">
            <h3><i class="fa fa-music"></i> 音频</h3>
            <div class="row">
                <?php foreach ($audioFiles as $file): ?>
                <?php 
                    $fileName = htmlspecialchars($file['file']) . '.' . htmlspecialchars($file['type']);
                    $filePath = "../output/output/" . $fileName;
                ?>
                <div class="col-lg-3 col-md-4 col-sm-6 post-item">
                    <div class="main" style="height: 200px; background-color: #f9f9f9; display: flex; align-items: center; justify-content: center; border-radius: 6px; overflow: hidden;">
                        <a href="<?php echo $filePath; ?>" class="link-item" title="<?php echo $fileName; ?>" target="_blank">
                            <i class="fa fa-file-audio-o" style="font-size: 48px; color: #3f382e;"></i>
                            <div class="title" style="bottom: 10px;">
                                <p style="font-size: 12px; color: #010101; margin: 0; word-break: break-all; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?php echo $fileName; ?></p>
                            </div>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- 无文件提示 (保持不变) -->
        <?php if (empty($userFiles)): ?>
        <div class="no-files" style="text-align: center; margin: 60px 0;">
            <p style="font-size: 18px; color: #999;">暂无文件记录</p>
        </div>
        <?php endif; ?>
    </div>
</div>


<?php include("footer.php"); ?>