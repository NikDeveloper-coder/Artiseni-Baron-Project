<!--rate button-->
<button id="openRatingModalBtn" class="fixed bottom-6 right-6 z-40 bg-gray-600 hover:bg-gray-700 text-white font-semibold py-3 px-5 rounded-full shadow-xl transition-all duration-300 flex items-center gap-2 group">
    <i class="fas fa-star text-yellow-300 group-hover:animate-pulse"></i>
    <span class="hidden sm:inline">Rate Us</span>
    <i class="fas fa-comment-dots sm:hidden"></i>
</button>

<!-- rate form overlay -->
<div id="ratingModalOverlay" class="rating-modal-overlay fixed inset-0 z-50 flex items-end md:items-center justify-center bg-black/70 backdrop-blur-sm opacity-0 invisible transition-all duration-300">
    <!-- Modal Panel - with increased opacity (solid dark background) -->
    <div id="ratingModalPanel" class="rating-modal-panel bg-gray-900/95 w-full md:max-w-lg md:rounded-2xl rounded-2xl shadow-2xl transform transition-all duration-400 ease-out translate-y-full md:translate-y-0 md:scale-95 md:opacity-0 max-w-[95%] md:max-w-lg mx-auto">

        <!-- Rating Form Content -->
        <div class="p-5 md:p-6 rating-modal-scroll overflow-y-auto max-h-[85vh]">
            <!-- Header -->
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl md:text-2xl font-bold text-white flex items-center gap-2">
                    <i class="fas fa-star text-white-400"></i>
                    Share Your Feedback
                </h2>
                <button id="closeRatingModalBtn" class="text-gray-400 hover:text-white transition-colors text-2xl leading-none">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <p class="text-sm text-gray-300 mb-5 border-l-4 border-blue-500 pl-3">Your feedback helps us improve!</p>

            <form id="ratingForm">
                <!-- Question 1: Design -->
                <div class="form-section">
                    <label class="form-label">How do you find the design of the website? <span class="required-star">*</span></label>
                    <div class="radio-group-horizontal">
                        <label class="radio-option"><input type="radio" name="design" value="Poor"> Poor</label>
                        <label class="radio-option"><input type="radio" name="design" value="Average"> Average</label>
                        <label class="radio-option"><input type="radio" name="design" value="Good"> Good</label>
                        <label class="radio-option"><input type="radio" name="design" value="Excellent"> Excellent</label>
                    </div>
                    <input type="text" id="designOther" placeholder="Other (please specify)" class="other-input mt-2">
                </div>

                <!-- Question 2: Layout clarity -->
                <div class="form-section">
                    <label class="form-label">Is the layout clear and easy to understand? <span class="required-star">*</span></label>
                    <div class="radio-group-horizontal">
                        <label class="radio-option"><input type="radio" name="layout" value="Yes"> Yes</label>
                        <label class="radio-option"><input type="radio" name="layout" value="No"> No</label>
                        <label class="radio-option"><input type="radio" name="layout" value="Other"> Other</label>
                    </div>
                    <input type="text" id="layoutOther" placeholder="Other (please specify)" class="other-input mt-2">
                </div>

                <!-- Question 3: Load speed -->
                <div class="form-section">
                    <label class="form-label">How fast does the website load? <span class="required-star">*</span></label>
                    <div class="radio-group-horizontal">
                        <label class="radio-option"><input type="radio" name="speed" value="Very Slow"> Very Slow</label>
                        <label class="radio-option"><input type="radio" name="speed" value="Slow"> Slow</label>
                        <label class="radio-option"><input type="radio" name="speed" value="Average"> Average</label>
                        <label class="radio-option"><input type="radio" name="speed" value="Fast"> Fast</label>
                        <label class="radio-option"><input type="radio" name="speed" value="Very Fast"> Very Fast</label>
                    </div>
                    <input type="text" id="speedOther" placeholder="Other (please specify)" class="other-input mt-2">
                </div>

                <!-- Question 4: Lag/issues -->
                <div class="form-section">
                    <label class="form-label">Did you experience any lag or issues? <span class="required-star">*</span></label>
                    <div class="radio-group-horizontal">
                        <label class="radio-option"><input type="radio" name="issues" value="Yes"> Yes</label>
                        <label class="radio-option"><input type="radio" name="issues" value="No"> No</label>
                        <label class="radio-option"><input type="radio" name="issues" value="Other"> Other</label>
                    </div>
                    <input type="text" id="issuesOther" placeholder="Other (please specify)" class="other-input mt-2">
                </div>

                <!-- Question 5: Missing features -->
                <div class="form-section">
                    <label class="form-label">Is there any feature missing that you expected?</label>
                    <textarea id="missingFeatures" rows="2" class="feedback-textarea" placeholder="What feature would you like to see?"></textarea>
                </div>

                <!-- Question 6: What did you NOT like? -->
                <div class="form-section">
                    <label class="form-label">What did you NOT like about the website?</label>
                    <textarea id="dislikes" rows="2" class="feedback-textarea" placeholder="Tell us what didn't meet your expectations..."></textarea>
                </div>

                <!-- Question 7: What can we improve? -->
                <div class="form-section">
                    <label class="form-label">What can we improve? <span class="required-star">*</span></label>
                    <div class="radio-group-horizontal mb-2">
                        <label class="radio-option"><input type="radio" name="improvement" value="Good"> Good</label>
                        <label class="radio-option"><input type="radio" name="improvement" value="Ok"> Ok</label>
                        <label class="radio-option"><input type="radio" name="improvement" value="Bad"> Bad</label>
                    </div>
                    <textarea id="improvementDetails" rows="2" class="feedback-textarea" placeholder="Please share your improvement suggestions..."></textarea>
                </div>

                <!-- Error Message -->
                <div id="formErrorMsg" class="text-red-400 text-sm mt-2 hidden"></div>

                <!-- Submit Button -->
                <button id="submitRatingBtn" type="button" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl transition-all duration-200 flex items-center justify-center gap-2 shadow-md mt-4">
                    Submit Feedback
                </button>

                <!-- Success Message -->
                <div id="formSuccessMsg" class="mt-3 text-center text-sm font-medium hidden"></div>
            </form>
        </div>
    </div>
</div>