
// Mở hoặc đóng chatbot
function toggleAIChat() {
    const chatBox = document.getElementById('aiChatBox');

    if (chatBox.style.display === 'block') {
        chatBox.style.display = 'none';
    } else {
        chatBox.style.display = 'block';
        document.getElementById('aiChatInput').focus();
    }
}

// Hiển thị tin nhắn
function addAIMessage(message, type) {
    const messages = document.getElementById('aiChatMessages');

    const messageElement = document.createElement('div');
    messageElement.className = 'ai-message ' + type;
    messageElement.textContent = message;

    messages.appendChild(messageElement);
    messages.scrollTop = messages.scrollHeight;
}

// Gửi câu hỏi đến AIController
async function sendAIMessage() {
    const input = document.getElementById('aiChatInput');
    const message = input.value.trim();

    if (message === '') {
        return;
    }

    // Hiển thị câu hỏi
    addAIMessage(message, 'user');
    input.value = '';

    // Thông báo đang xử lý
    const messages = document.getElementById('aiChatMessages');
    const loading = document.createElement('div');

    loading.className = 'ai-message bot';
    loading.textContent = 'AUK đang tìm kiếm...';

    messages.appendChild(loading);
    messages.scrollTop = messages.scrollHeight;

    try {
        const formData = new FormData();

        // Tạm thời gửi toàn bộ câu hỏi dưới dạng từ khóa
        formData.append('keyword', message);

        const response = await fetch(
            'index.php?controller=ai&action=chat',
            {
                method: 'POST',
                body: formData
            }
        );

        const result = await response.text();

        console.log('HTTP STATUS:', response.status);
        console.log('PHP RESPONSE:', result);

        const data = JSON.parse(result);

        loading.remove();

        if (data.success && data.cars.length > 0) {
            addAIMessage(data.message, 'bot');

            data.cars.forEach(function(car) {
                let carInfo =
                    '🚘 ' + car.TenMauXe +
                    '\nPhân khúc: ' + car.TenPhanKhuc +
                    '\nSố chỗ: ' + (car.SoChoNgoi || 'Chưa cập nhật') +
                    '\nGiá thuê: ' +
                    Number(car.GiaThueNgay).toLocaleString('vi-VN') +
                    ' VNĐ/ngày' +
                    '\nXe sẵn sàng: ' + car.SoXeSanSang;

                addAIMessage(carInfo, 'bot');
            });
        } else {
            addAIMessage(
                data.message || 'Chưa tìm thấy xe phù hợp.',
                'bot'
            );
        }

    } catch (error) {
        loading.remove();

        addAIMessage(
            'Xin lỗi, hiện tại chưa thể kết nối hệ thống. Vui lòng thử lại.',
            'bot'
        );

        console.error('Lỗi chatbot:', error);
    }
}
