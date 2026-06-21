<?php
$id="guttmann";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>图像生成</title>
    <!-- 引入项目现有的CSS文件 -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/form.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
<?php include("header.php"); ?>

<div class="container" style="padding: 20px 0;">
    <h1>图像生成</h1>

    <form class="comfy-form" id="pulid-form" action="90t2i.php" method="post">

        <!-- Prompt -->
        <input type="hidden" name="pulid" id="pulid" value="pulid">
        <input type="hidden" name="id" id="id" value="<?php echo $id;?>">
        
        <!-- 添加隐藏的width和height字段，用于存储分辨率预设的值 -->
        <input type="hidden" name="width" value="1024" id="width-value">
        <input type="hidden" name="height" value="576" id="height-value">
        
        <div class="form-group">
            <label>Prompt（正向提示词）</label>
            <textarea name="prompt" rows="3" placeholder="输入您的正向提示词..."></textarea>
        </div>

        <div class="form-group">
            <label>Negative Prompt（反向提示词）</label>
            <textarea name="negative_prompt" rows="2" placeholder="输入您的反向提示词..."></textarea>
        </div>

        <!-- Image Size - 只保留分辨率预设按钮，取消width和height输入框 -->
        <div class="form-group">
            <label>分辨率选择</label>
            <div class="resolution-presets">
                <button type="button" class="preset-btn" data-width="1920" data-height="1080">横向 (1920*1080)</button>
                <button type="button" class="preset-btn" data-width="1080" data-height="1920">纵向 (1080*1920)</button>
                <button type="button" class="preset-btn" data-width="1024" data-height="1024">方形 (1024*1024)</button>
                <button type="button" class="preset-btn" data-width="720" data-height="480">横向 (720*480)</button>
                <button type="button" class="preset-btn" data-width="480" data-height="720">竖向 (408*720)</button>
            </div>
        </div>

        <button type="submit" class="primary-btn large" style="width: 100%;">Run Workflow</button>
    </form>

    <div id="result"></div>
</div>

<script>
// 修改分辨率预设功能，使用隐藏字段存储值
const widthValue = document.getElementById('width-value');
const heightValue = document.getElementById('height-value');
const presetButtons = document.querySelectorAll('.preset-btn');

// 初始化默认选中的预设按钮
let defaultWidth = widthValue.value;
let defaultHeight = heightValue.value;
presetButtons.forEach(button => {
    if (button.getAttribute('data-width') == defaultWidth && button.getAttribute('data-height') == defaultHeight) {
        button.classList.add('active');
    }
});

presetButtons.forEach(button => {
    button.addEventListener('click', () => {
        const width = button.getAttribute('data-width');
        const height = button.getAttribute('data-height');
        
        // 更新隐藏字段的值
        widthValue.value = width;
        heightValue.value = height;
        
        // 高亮选中的预设按钮
        presetButtons.forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');
    });
});

// 表单提交处理
const form = document.getElementById('pulid-form');
form.addEventListener('submit', function() {
    console.log('表单提交');
    console.log('当前分辨率: ' + widthValue.value + 'x' + heightValue.value);    
});
</script>



<?php include("footer.php"); ?>
</body>
</html>
