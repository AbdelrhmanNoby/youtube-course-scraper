document.addEventListener('DOMContentLoaded', function () {
    let currentTaskId = null;
    let pollInterval = null;

    const mainCancelBtn = document.getElementById('main-cancel-btn');
    if (mainCancelBtn) {
        mainCancelBtn.addEventListener('click', function (e) {
            e.preventDefault();
            if (!currentTaskId) {
                Swal.fire({
                    icon: 'info',
                    title: 'تنبيه',
                    text: 'لا توجد عملية جمع قيد التنفيذ حالياً.',
                    confirmButtonColor: '#ac2c1e',
                    confirmButtonText: 'حسناً'
                });
                return;
            }

            Swal.fire({
                title: 'تأكيد الإيقاف',
                text: 'هل أنت متأكد من إيقاف عملية الجمع الحالية؟',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ac2c1e',
                cancelButtonColor: '#555e78',
                confirmButtonText: 'نعم، أوقف العملية',
                cancelButtonText: 'إلغاء'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('/cancel-task', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ task_id: currentTaskId })
                    }).then(() => {
                        if (pollInterval) clearInterval(pollInterval);
                        const modal = document.getElementById('delivery-modal');
                        if (modal) modal.classList.add('hidden');

                        Swal.fire({
                            title: 'تم الإيقاف!',
                            text: 'تم إيقاف عملية الجمع المفتوحة بنجاح.',
                            icon: 'success',
                            confirmButtonColor: '#ac2c1e',
                            confirmButtonText: 'حسناً'
                        });
                        currentTaskId = null;
                    });
                }
            });
        });
    }

    const startBtn = document.getElementById('start-btn');
    if (startBtn) {
        startBtn.addEventListener('click', function (e) {
            e.preventDefault();
            const categoriesInput = document.getElementById('categories-input');
            const categories = categoriesInput ? categoriesInput.value : '';

            if (!categories.trim()) return;

            const modal = document.getElementById('delivery-modal');
            if (modal) modal.classList.remove('hidden');

            fetch('/fetch', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ categories: categories })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        document.getElementById('modal-message').innerText = "جاري جمع الدورات في الخلفية، يرجى الانتظار...";
                        document.getElementById('modal-submessage').innerText = "سيتم تحديث الصفحة فور انتهاء العملية. لا تقم بإغلاق هذه النافذة.";

                        currentTaskId = data.task_id;

                        if (currentTaskId) {
                            const cancelBtn = document.getElementById('cancel-task-btn');
                            if (cancelBtn) {
                                cancelBtn.onclick = function () {
                                    fetch('/cancel-task', {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                        },
                                        body: JSON.stringify({ task_id: currentTaskId })
                                    }).then(() => {
                                        if (pollInterval) clearInterval(pollInterval);
                                        document.getElementById('delivery-modal').classList.add('hidden');
                                        currentTaskId = null;
                                    });
                                };
                            }

                            pollInterval = setInterval(() => {
                                fetch('/check-task/' + currentTaskId)
                                    .then(res => res.json())
                                    .then(taskData => {
                                        if (taskData.status === 'completed') {
                                            clearInterval(pollInterval);
                                            currentTaskId = null;
                                            window.location.reload();
                                        } else if (taskData.status === 'failed') {
                                            clearInterval(pollInterval);
                                            currentTaskId = null;
                                            document.getElementById('modal-message').innerText = "حدث خطأ أثناء جمع الدورات.";
                                            document.getElementById('modal-submessage').innerText = "الرجاء المحاولة مرة أخرى وتفقد سجل الأخطاء.";
                                        }
                                    }).catch(err => console.error(err));
                            }, 3000);
                        }
                    } else {
                        document.getElementById('modal-message').innerText = "حدث خطأ ما.";
                        document.getElementById('modal-submessage').innerText = "يرجى المحاولة مرة أخرى.";
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        });
    }
});
