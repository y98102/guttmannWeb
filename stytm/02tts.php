<?php   
include("auth.php");
?>

<html>
<head>
    <title>仿真广告数创生成服务</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/style1.css" rel="stylesheet" type="text/css" />
    <link href="../dhznt/css/form.css" rel="stylesheet" type="text/css" />
    <script type="text/javascript" src="js/jquery-1.10.1.min.js"></script>
    <script type="text/javascript" src="js/idangerous.swiper.min.js"></script>
    <script type="text/javascript">
      $(function(){
         new WOW().init();
         $(".imgbox").hover(function(){
            $(this).find("img").eq(0).addClass("scale-1x")
        },function(){
            $(this).find("img").eq(0).removeClass("scale-1x")
        })})
    </script>
</head>
<body>
    <div class="intopadv">   
        <div class="content" >
            定制版营销员实例
        </div>
    </div>

    <div class="header">
        <div>
            <div class="inmuen">
                <ul style="z-index: 999;">
                    <li><a href="index.php">首页</a></li>
                    <li><a href="02custom.php">形象定制</a></li>
                    <li><a href="02tts.php">声音克隆和生成</a></li>
                    <li><a href="02ti2v.php">生成实例</a></li>                    
                    <li><a href="#"><?php echo $_SESSION['username']?></a> <a href="logout.php">[退出]</a></li>
                </ul>
            </div>
            
        </div>
    </div>
<div class="webmain">
<!-- Section -->

    <div class="section white1">   

    <div class="container" style="padding: 20px 0;">
  <h1>语音合成工作流</h1>

  <form class="comfy-form" style="width: 80vh;" id="tts-form" action="03tts_submit.php" method="post" enctype="multipart/form-data">

    <!-- 文本输入 -->
    <div class="form-group">
      <label>合成文本</label>
      <textarea name="text" id="tts-text" rows="3" placeholder="请输入要生成的语音内容">您好，我是中国移动拟真营销员，是您的专属智能销售分身，能为您提供7天24小时产品介绍，广告推广，演示说明等服务。</textarea>
    </div>

    <!-- 音色选择 -->
    <div class="form-group">
      <label>音色选择</label>
      <select name="voice" id="voice" class="form-control">
        <!-- 音色选项保持不变 -->
        <option value="FF7-爱丽丝.WAV">爱丽丝</option>
        <option value="FF7-蒂法.WAV">蒂法</option>
        <option value="LOL-亚托克斯.wav">亚托克斯</option>
        <option value="三国杀-曹操.WAV">三国杀-曹操</option>
        <option value="不羁青年.mp3">不羁青年</option>
        <option value="使命召唤-Ghost.WAV">使命召唤-Ghost</option>
        <option value="傲娇御姐.mp3">傲娇御姐</option>
        <option value="凡人修仙传-紫灵.mp3">凡人修仙传-紫灵</option>
        <option value="北京大爷.mp3">北京大爷</option>
        <option value="南方小哥.mp3">南方小哥</option>
        <option value="原神-胡桃.WAV">原神-胡桃</option>
        <option value="原神-雷电将军.WAV">原神-雷电将军</option>
        <option value="周杰伦_.flac">周杰伦_</option>
        <option value="哪吒 低迷.wav">哪吒 低迷</option>
        <option value="嚣张小妞.mp3">嚣张小妞</option>
        <option value="守望先锋-DVA.WAV">守望先锋-DVA</option>
        <option value="小智机器人-台湾女孩.wav">小智机器人-台湾女孩</option>
        <option value="徐志胜.wav">徐志胜</option>
        <option value="御姐配音.wav">御姐配音</option>
        <option value="恋与深空-夏以昼.WAV">恋与深空-夏以昼</option>
        <option value="恋与深空-秦彻.WAV">恋与深空-秦彻</option>
        <option value="恋与深空-黎深.WAV">恋与深空-黎深</option>
        <option value="憨憨萌兽.mp3">憨憨萌兽</option>
        <option value="我的英雄学院-绿谷出久.WAV">我的英雄学院-绿谷出久</option>
        <option value="抖音-读小说.wav">抖音-读小说</option>
        <option value="播音中年男.mp3">播音中年男</option>
        <option value="新闻女声.WAV" selected>新闻女声</option>
        <option value="星穹铁道-卡夫卡.WAV">星穹铁道-卡夫卡</option>
        <option value="星穹铁道-流莹.WAV">星穹铁道-流莹</option>
        <option value="星穹铁道-黄泉.WAV">星穹铁道-黄泉</option>
        <option value="机械战甲.mp3">机械战甲</option>
        <option value="林志玲.wav">林志玲</option>
        <option value="林黛玉.wav">林黛玉</option>
        <option value="沉稳高管.mp3">沉稳高管</option>
        <option value="清澈弟弟.mp3">清澈弟弟</option>
        <option value="温暖少女.mp3">温暖少女</option>
        <option value="温暖闺蜜.mp3">温暖闺蜜</option>
        <option value="温柔学姐.mp3">温柔学姐</option>
        <option value="温润男声.mp3">温润男声</option>
        <option value="温润青年.mp3">温润青年</option>
        <option value="港普空姐.mp3">港普空姐</option>
        <option value="火影-雏田.WAV">火影-雏田</option>
        <option value="热心大婶.mp3">热心大婶</option>
        <option value="率真小老弟.mp3">率真小老弟</option>
        <option value="甜美女声.mp3">甜美女声</option>
        <option value="电台男主播.mp3">电台男主播</option>
        <option value="碧瑶.MP3">碧瑶</option>
        <option value="纳西妲.mp3">纳西妲</option>
        <option value="罗振宇老师.wav">罗振宇老师</option>
        <option value="花甲奶奶.mp3">花甲奶奶</option>
        <option value="蔡徐坤.wav">蔡徐坤</option>
        <option value="说书人.WAV">说书人</option>
        <option value="软糯女孩.mp3">软糯女孩</option>
        <option value="钟离.wav">钟离</option>
        <option value="阅历姐姐.mp3">阅历姐姐</option>
        <option value="随性男青.mp3">随性男青</option>
        <option value="鬼灭之刃-炭治郎.WAV">鬼灭之刃-炭治郎</option>
        <option value="鬼灭之刃-祢豆子.WAV">鬼灭之刃-祢豆子</option>
      </select>
      <button type="button" class="preset-btn" id="preview-voice">试听</button>
      <!-- 添加上传音色按钮 -->
      <button type="button" class="preset-btn" id="upload-voice">上传音色</button>
      <!-- 隐藏的文件选择框，限制只能选择音频文件 -->
      <input type="file" id="voice-upload-input" name="voice-upload-input" accept="audio/*" style="display:none;">
      <audio id="voice-preview" controls style="display:none; margin-top: 5px; width:100%;"></audio>
    </div>

    <!-- 语速 -->
    <div class="form-group">
      <label>语速 (Speed)</label>
      <select name="speed" id="speed" class="form-control">
        <option value="very_low">低</option>
        <option value="low">稍低</option>
        <option value="moderate" selected>标准</option>
        <option value="high">稍高</option>
        <option value="very_high">高</option>
      </select>
    </div>

    <!-- 音调 -->
    <div class="form-group">
      <label>音调 (Pitch)</label>
      <select name="pitch" id="pitch" class="form-control">
        <option value="very_low">慢</option>
        <option value="low">稍慢</option>
        <option value="moderate" selected>标准</option>
        <option value="high">稍快</option>
        <option value="very_high">快</option>
      </select>
    </div>

    <button type="submit" class="primary-btn large" style="width: 100%;">提交生成</button>
  </form>
</div>

<script>
const previewBtn = document.getElementById('preview-voice');
const previewAudio = document.getElementById('voice-preview');
const voiceSelect = document.getElementById('voice');
const uploadBtn = document.getElementById('upload-voice');
const uploadInput = document.getElementById('voice-upload-input');

// 点击试听按钮
previewBtn.addEventListener('click', function() {
  const voice = voiceSelect.value;
  const src = "http://36.134.172.189:7710/output/audio/TimbreModel/" + encodeURIComponent(voice);

  // 如果当前没有加载或src不同，则更新
  if (previewAudio.src !== src) {
    previewAudio.src = src;
  }

  if (previewAudio.paused) {
    previewAudio.style.display = 'block';
    previewAudio.play();
    previewBtn.textContent = "暂停";
  } else {
    previewAudio.pause();
    previewBtn.textContent = "试听";
  }
});

// 播放结束时恢复按钮状态
previewAudio.addEventListener('ended', function() {
  previewBtn.textContent = "试听";
});

// 下拉框更换时，仅更新音频源，不自动播放
voiceSelect.addEventListener('change', function() {
  const voice = voiceSelect.value;
  const src = "http://127.0.0.1:7710/output/audio/TimbreModel/" + encodeURIComponent(voice);

  previewAudio.pause();
  previewAudio.src = src;   // 更新新音色的音频文件
  previewBtn.textContent = "试听"; // 按钮状态重置
  
  // 添加这行代码来清空文件选择框
  uploadInput.value = '';
});

// 添加上传音色按钮的点击事件
uploadBtn.addEventListener('click', function() {
  uploadInput.click();
});

// 处理文件选择事件 - 修改为显示播放器并播放选择的音频
uploadInput.addEventListener('change', function(e) {
  if (e.target.files && e.target.files[0]) {
    // 创建音频文件的URL
    const file = e.target.files[0];
    const audioURL = URL.createObjectURL(file);
    
    // 更新音频源并显示播放器
    previewAudio.src = audioURL;
    previewAudio.style.display = 'block';
    
    // 播放音频
    previewAudio.play().catch(error => {
      console.error('播放失败:', error);
    });
    
    // 更新按钮状态
    previewBtn.textContent = "暂停";
    
    // 移除这行代码，它会清空选择的文件！
    // e.target.value = '';
  }
});
</script>



<?php include("footer.php"); ?>
</body>
</html>
