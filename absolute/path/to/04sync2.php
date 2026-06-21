<script>
// 简单的loading动画效果，可配置完成时间
window.onload = function() {
    var fill = document.querySelector('.loading-bar .fill');
    var width = 0;
    
    // 配置总完成时间（秒）- 这里设置为300秒，您可以根据需要修改
    var totalTimeSeconds = 3+Math.floor(Math.random() * 10);
    // 计算每100毫秒增加的宽度比例
    var incrementPerInterval = 80 / (totalTimeSeconds * 10);
    // 设置较小的时间间隔以获得更平滑的动画效果
    var interval = setInterval(function() {
        if (width >= 80) { // 只加载到80%，表示正在处理中
            clearInterval(interval);
        } else {
            width += incrementPerInterval;
            if (width > 80) width = 80;
            fill.style.width = width + '%';
        }
    }, 100);
};
</script>