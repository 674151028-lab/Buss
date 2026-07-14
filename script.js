// ดักจับจังหวะการกดส่งฟอร์มข้อมูล
document.getElementById('profileForm').addEventListener('submit', function(event) {
    // ป้องกันหน้าจอบราวเซอร์รีเฟรชตัวเองเพื่อให้ข้อมูลทำงานได้ต่อเนื่อง
    event.preventDefault();

    // 1. ดึงค่าจากอินพุตฟอร์มหลักด้านบน
    const fullname = document.getElementById('fullname').value;
    const age = document.getElementById('age').value;
    const province = document.getElementById('province').value;
    const email = document.getElementById('email').value;

    // 2. แสตมป์เวลาในรูปแบบ DD/MM/YYYY HH:MM:SS ให้เหมือนภาพตัวอย่าง
    const now = new Date();
    const day = String(now.getDate()).padStart(2, '0');
    const month = String(now.getMonth() + 1).padStart(2, '0');
    const year = now.getFullYear();
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    const seconds = String(now.getSeconds()).padStart(2, '0');
    
    const formattedTimestamp = `${day}/${month}/${year} ${hours}:${minutes}:${seconds}`;

    // 3. แนบค่าตัวแปรลงไปแสดงในกล่องแสดงผลลัพธ์
    document.getElementById('outFullname').textContent = fullname;
    document.getElementById('outAge').textContent = age;
    document.getElementById('outProvince').textContent = province;
    document.getElementById('outEmail').textContent = email;
    document.getElementById('outTimestamp').textContent = formattedTimestamp;

    // 4. สั่งให้เปิดส่วนแสดงผลลัพธ์ทันที
    const resultSection = document.getElementById('resultSection');
    resultSection.style.display = 'block';

    // เลื่อนหน้าจอลงมายังกล่องผลลัพธ์อย่างนุ่มนวล
    resultSection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
});