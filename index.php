<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แนะนำตัวหน่อย</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <div class="main-container">
        <div class="card form-card">
            <h2 class="form-title">แนะนำตัวหน่อย</h2>
            <form id="profileForm">
                <div class="form-group">
                    <label for="fullname">ชื่อ-นามสกุล</label>
                    <input type="text" id="fullname" placeholder="สมหญิง สวยงาม" required autocomplete="off">
                </div>
                
                <div class="form-group">
                    <label for="age">อายุ</label>
                    <input type="number" id="age" placeholder="21" required>
                </div>
                
                <div class="form-group">
                    <label for="province">จังหวัด</label>
                    <input type="text" id="province" placeholder="สงขลา" required autocomplete="off">
                </div>
                
                <div class="form-group">
                    <label for="email">อีเมล</label>
                    <input type="email" id="email" placeholder="norathep@c-fiber.com" required autocomplete="off">
                </div>
                
                <button type="submit" class="btn-submit">
                    <i class="fa-solid fa-paper-plane btn-icon"></i> ส่งข้อมูล
                </button>
            </form>
        </div>

        <div class="result-section" id="resultSection" style="display: none;">
            <div class="result-header">
                <i class="fa-solid fa-chart-simple header-icon"></i> ผลลัพธ์
            </div>
            
            <div class="card result-card">
                <div class="replica-window">
                    <h2 class="form-title-replica">แนะนำตัวหน่อย</h2>
                    
                    <div class="replica-fields">
                        <div class="replica-group">
                            <label>ชื่อ-นามสกุล</label>
                            <div class="replica-input-placeholder">เช่น สมชาย ใจดี</div>
                        </div>
                        <div class="replica-group">
                            <label>อายุ</label>
                            <div class="replica-input-placeholder">เช่น 22</div>
                        </div>
                        <div class="replica-group">
                            <label>จังหวัด</label>
                            <div class="replica-input-placeholder">เช่น เชียงใหม่</div>
                        </div>
                        <div class="replica-group">
                            <label>อีเมล</label>
                            <div class="replica-input-placeholder">เช่น somchai@email.com</div>
                        </div>
                    </div>
                    
                    <div class="btn-submit-replica">ส่งข้อมูล</div>
                </div>
                
                <div class="output-data-block">
                    <p><i class="fa-solid fa-circle-user data-icon"></i> <strong>ชื่อ:</strong> <span id="outFullname"></span></p>
                    <p><i class="fa-solid fa-calendar-check data-icon"></i> <strong>อายุ:</strong> <span id="outAge"></span> ปี</p>
                    <p><i class="fa-solid fa-location-dot data-icon"></i> <strong>จังหวัด:</strong> <span id="outProvince"></span></p>
                    <p><i class="fa-solid fa-envelope-open-text data-icon"></i> <strong>อีเมล:</strong> <span id="outEmail"></span></p>
                </div>
                
                <hr class="section-divider">
                
                <div class="timestamp-block">
                    <i class="fa-solid fa-clock clock-icon"></i> รับข้อมูลเมื่อ: <span id="outTimestamp"></span>
                </div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>