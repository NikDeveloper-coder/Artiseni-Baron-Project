<?= $this->extend('admin/admin_dashboard') ?>
<?= $this->section('content') ?>

<div class="flex items-end justify-between gap-3 mb-5">
    <div>
        <h1 class="text-2xl font-bold">Social Media Content</h1>
        <p class="text-sm text-gray-500">Update your social media links.</p>
    </div>
</div>

<div class="card bg-base-100 border border-base-300 shadow-sm">
    <div class="card-body">

        <!-- Alerts -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0 stroke-current" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span><?= esc(session()->getFlashdata('success')) ?></span>
            </div>
        <?php elseif (session()->getFlashdata('reject')): ?>
            <div class="alert alert-error mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0 stroke-current" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77-1.333.192 3 1.732 3z" />
                </svg>
                <span><?= esc(session()->getFlashdata('reject')) ?></span>
            </div>
        <?php endif; ?>

        <!-- FORM -->
        <form id="socialForm"
            class="grid grid-cols-1 lg:grid-cols-2 gap-4"
            method="post"
            action="<?= base_url('admin/social-media/save') ?>"
            novalidate>
            <?= csrf_field() ?>

            <!-- Facebook -->
            <div class="form-control">
                <label class="label">
                    <span class="label-text font-semibold">Facebook URL</span>
                </label>
                <input id="facebook" name="facebook" type="text"
                    value="<?= old('facebook', $social['facebook'] ?? '') ?>"
                    placeholder="<?= $social['facebook'] ?? 'https://facebook.com/yourpage' ?>"
                    class="input input-bordered w-full"
                    oninput="handleUrlInput(this)" />
                <p class="mt-1 text-sm text-red-600 hidden" id="facebook-error"></p>
                <label class="label">
                    <span class="label-text-alt text-gray-500">Tip: paste full link, we auto-add https:// if missing.</span>
                </label>
            </div>

            <!-- Instagram -->
            <div class="form-control">
                <label class="label">
                    <span class="label-text font-semibold">Instagram URL</span>
                </label>
                <input id="instagram" name="instagram" type="text"
                    value="<?= old('instagram', $social['instagram'] ?? '') ?>"
                    placeholder="<?= $social['instagram'] ?? 'https://instagram.com/yourusername' ?>"
                    class="input input-bordered w-full"
                    oninput="handleUrlInput(this)" />
                <p class="mt-1 text-sm text-red-600 hidden" id="instagram-error"></p>
            </div>

            <!-- TikTok -->
            <div class="form-control">
                <label class="label">
                    <span class="label-text font-semibold">TikTok URL</span>
                </label>
                <input id="tiktok" name="tiktok" type="text"
                    value="<?= old('tiktok', $social['tiktok'] ?? '') ?>"
                    placeholder="<?= $social['tiktok'] ?? 'https://www.tiktok.com/@yourusername' ?>"
                    class="input input-bordered w-full"
                    oninput="handleUrlInput(this)" />
                <p class="mt-1 text-sm text-red-600 hidden" id="tiktok-error"></p>
            </div>

            <!-- YouTube -->
            <div class="form-control">
                <label class="label">
                    <span class="label-text font-semibold">YouTube URL</span>
                </label>
                <input id="youtube" name="youtube" type="text"
                    value="<?= old('youtube', $social['youtube'] ?? '') ?>"
                    placeholder="<?= $social['youtube'] ?? 'https://youtube.com/@yourchannel' ?>"
                    class="input input-bordered w-full"
                    oninput="handleUrlInput(this)" />
                <p class="mt-1 text-sm text-red-600 hidden" id="youtube-error"></p>
            </div>

            <!-- WhatsApp -->
            <div class="form-control">
                <label class="label">
                    <span class="label-text font-semibold">WhatsApp Link</span>
                </label>
                <input id="whatsapp" name="whatsapp" type="text"
                    value="<?= old('whatsapp', $social['whatsapp'] ?? '') ?>"
                    placeholder="<?= $social['whatsapp'] ?? 'https://wa.me/60123456789' ?>"
                    class="input input-bordered w-full"
                    oninput="handleWhatsappInput(this)" />
                <p class="mt-1 text-sm text-red-600 hidden" id="whatsapp-error"></p>
                <label class="label">
                    <span class="label-text-alt text-gray-500">Format: https://wa.me/60xxxxxxxxx</span>
                </label>
            </div>

            <!-- Email -->
            <div class="form-control">
                <label class="label">
                    <span class="label-text font-semibold">Email</span>
                </label>
                <input id="email" name="email" type="text"
                    value="<?= old('email', $social['email'] ?? '') ?>"
                    placeholder="<?= $social['email'] ?? 'example@email.com' ?>"
                    class="input input-bordered w-full"
                    oninput="handleEmailInput(this)" />
                <p class="mt-1 text-sm text-red-600 hidden" id="email-error"></p>
            </div>
        </form>

        <!-- Confirm Save Modal -->
        <dialog id="saveConfirmModal" class="modal">
            <div class="modal-box">
                <h3 class="font-bold text-lg">Confirm Changes</h3>

                <p class="py-3 text-sm text-gray-600">
                    Are you sure you want to save these social media links?
                    <br>
                    This will update what appears on the website.
                </p>

                <div class="alert alert-warning text-sm mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 stroke-current" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77-1.333.192 3 1.732 3z" />
                    </svg>
                    <span>Please double-check the URLs before saving.</span>
                </div>

                <div class="modal-action">
                    <button type="button" class="btn btn-ghost" onclick="closeSaveModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary" form="socialForm">
                        Yes, Save
                    </button>
                </div>
            </div>
        </dialog>

        <div class="flex justify-end mb-4">
            <div class="flex gap-2">
                <button type="button" class="btn btn-ghost" onclick="resetSocialForm()">Reset</button>
                <button type="button" class="btn btn-primary" onclick="openSaveModal()">
                    Save Changes
                </button>
            </div>
        </div>

    </div>
</div>

<script src="<?= base_url('assets/js/admin js/content_validate.js') ?>"></script>

<?= $this->endSection() ?>