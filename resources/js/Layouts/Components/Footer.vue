<template>
    <footer class="bg-white p-4 mt-4">
        <div class="row">
            <div class="col-md-6">
                <div class="text-center text-md-left">
                    <p class="mb-0">
                        &copy; جميع الحقوق محفوظة
                        <span id="copyright">{{ new Date().getFullYear() }}</span>
                        - تم التطوير بواسطة <a href="#">eng-mohammed alshraee</a>
                    </p>
                </div>
            </div>
        </div>
    </footer>
</template>

<style scoped>
footer {
    margin-top: auto;
    border-top: 1px solid #eee;
}
</style>
