<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>داشبورد ساده</title>

    <!-- CSS بوت‌استرپ -->
    <link href="bootstrap/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>

<body>
    <!-- هدر -->
    <nav class="navbar navbar-dark bg-primary p-3">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">
                <img src="images/logo/logo.png" class="img-fluid bg-white p-2 rounded" width="100">
                 داشبورد مدیریت</span>
        </div>
    </nav>

    <!-- محتوای اصلی -->
    <div class="container-fluid mt-4">

    <div class="text-center">
    <h1 class="py-2 bg-primary  text-light">داشبورد اصلی</h1>
    <h1 class="py-2 bg-primary  text-light">عنوان دومg</h1>
    </div>
        <!-- ردیف کارت‌های آماری -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card text-white bg-primary">
                    <div class="card-body">
                        <h5 class="card-title">کاربران</h5>
                        <p class="card-text display-6">۱,۲۴۵</p>
                        <small>۱۲٪ افزایش</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <h5 class="card-title">فروش</h5>
                        <p class="card-text display-6">۳۴۲</p>
                        <small>۸٪ افزایش</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-warning">
                    <div class="card-body">
                        <h5 class="card-title">سفارشات</h5>
                        <p class="card-text display-6">۸۵</p>
                        <small>۵٪ کاهش</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-danger">
                    <div class="card-body">
                        <h5 class="card-title">بازدید</h5>
                        <p class="card-text display-6">۵,۶۷۸</p>
                        <small>۲۳٪ افزایش</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- ردیف نمودار و فعالیت‌ها -->
        <div class="row g-4">
            <!-- نمودار -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">نمودار فروش ماهانه</h5>
                    </div>
                    <div class="card-body">
                        <div class="bg-light p-5 text-center rounded">
                            <p class="text-muted">📈 نمودار فروش در اینجا نمایش داده می‌شود</p>
                            <div class="d-flex justify-content-around align-items-end mt-3" style="height: 150px;">
                                <div style="width: 30px; height: 50px;" class="bg-primary rounded"></div>
                                <div style="width: 30px; height: 80px;" class="bg-success rounded"></div>
                                <div style="width: 30px; height: 60px;" class="bg-warning rounded"></div>
                                <div style="width: 30px; height: 100px;" class="bg-danger rounded"></div>
                                <div style="width: 30px; height: 70px;" class="bg-info rounded"></div>
                                <div style="width: 30px; height: 90px;" class="bg-primary rounded"></div>
                            </div>
                            <div class="d-flex justify-content-around mt-2">
                                <small>فروردین</small>
                                <small>اردیبهشت</small>
                                <small>خرداد</small>
                                <small>تیر</small>
                                <small>مرداد</small>
                                <small>شهریور</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- فعالیت‌های اخیر -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">فعالیت‌های اخیر</h5>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                خرید جدید
                                <span class="badge bg-success rounded-pill">جدید</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                ثبت‌نام کاربر
                                <span class="badge bg-primary rounded-pill">۳ دقیقه</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                سفارش تکمیل شد
                                <span class="badge bg-info rounded-pill">۱۰ دقیقه</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                پیام جدید
                                <span class="badge bg-warning rounded-pill">۲۵ دقیقه</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                پرداخت انجام شد
                                <span class="badge bg-secondary rounded-pill">۱ ساعت</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- جدول داده‌ها -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">لیست آخرین سفارشات</h5>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-hover table-striped mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>نام مشتری</th>
                                    <th>محصول</th>
                                    <th>مبلغ</th>
                                    <th>وضعیت</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>۱</td>
                                    <td>احمد رضایی</td>
                                    <td>لپ‌تاپ</td>
                                    <td>۴۵,۰۰۰,۰۰۰ تومان</td>
                                    <td><span class="badge bg-success">تکمیل شده</span></td>
                                </tr>
                                <tr>
                                    <td>۲</td>
                                    <td>سارا محمدی</td>
                                    <td>گوشی موبایل</td>
                                    <td>۲۵,۰۰۰,۰۰۰ تومان</td>
                                    <td><span class="badge bg-warning">در انتظار</span></td>
                                </tr>
                                <tr>
                                    <td>۳</td>
                                    <td>علی کریمی</td>
                                    <td>هدفون</td>
                                    <td>۲,۵۰۰,۰۰۰ تومان</td>
                                    <td><span class="badge bg-danger">لغو شده</span></td>
                                </tr>
                                <tr>
                                    <td>۴</td>
                                    <td>مریم حسینی</td>
                                    <td>کیبورد</td>
                                    <td>۱,۸۰۰,۰۰۰ تومان</td>
                                    <td><span class="badge bg-info">در حال ارسال</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- فوتر -->
        <footer class="text-center text-muted mt-4 p-3 border-top">
            <small>داشبورد مدیریت © ۱۴۰۴ - تمامی حقوق محفوظ است</small>
        </footer>
    </div>

    <!-- جاوااسکریپت بوت‌استرپ -->
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>