<x-guest-layout>

    <!-- Plagiarism Checker Section -->
    <section class="plagiarism-checker-section">
        <!-- Title Section -->
        <div class="section-title plagiarism-checker-title text-center mb-5">
            <span>Check Plagiarism</span>
            <h2>Compare Two Contents</h2>
            <p>Upload or paste two texts for plagiarism analysis between two content, essays, or any written material.
            </p>
        </div>

        <!-- Main Content Layout -->
        <div class="container border p-4" data-aos="fade-up">
            <div class="row g-5">
                <!-- Left Column - Content Input -->
                <div class="col-lg-8">
                    <form id="plagiarismForm" class="needs-validation" novalidate>

                        <!-- First Content Group -->
                        <div class="content-group-container mb-4">
                            <div class="input-group-wrapper p-3">
                                <!-- Text Area -->
                                <textarea id="text1" name="text1" class="input-textarea-custom form-control" rows="6"
                                    placeholder="Paste first content here..." style="resize: none"></textarea>

                                <!-- File Upload Section -->
                                <div class="file-input-container mt-3">
                                    <label for="file1" class="file-input-label">
                                        <span class="file-input-button">Choose File</span>
                                        <i class="fas fa-upload"></i>
                                    </label>
                                    <input type="file" id="file1" class="file-input-hidden"
                                        accept=".txt,.pdf,.docx">
                                    <p id="file1-placeholder" class="file-input-placeholder ms-2 mt-1 mb-0">No file
                                        chosen</p>
                                </div>
                            </div>
                        </div>

                        <!-- Second Content Group -->
                        <div class="content-group-container mb-4">
                            <div class="input-group-wrapper p-3">
                                <!-- Text Area -->
                                <textarea id="text2" name="text2" class="input-textarea-custom form-control" rows="6"
                                    placeholder="Paste second content here..." style="resize: none"></textarea>

                                <!-- File Upload Section -->
                                <div class="file-input-container mt-3">
                                    <label for="file2" class="file-input-label">
                                        <span class="file-input-button">Choose File</span>
                                        <i class="fas fa-upload"></i>
                                    </label>
                                    <input type="file" id="file2" class="file-input-hidden"
                                        accept=".txt,.pdf,.docx">
                                    <p id="file2-placeholder" class="file-input-placeholder ms-2 mt-1 mb-0">No file
                                        chosen</p>
                                </div>
                            </div>
                        </div>

                        <div id="formAlert" class="alert alert-danger d-none mt-3" role="alert"></div>

                        <!-- Submit Button -->
                        <div class="d-flex align-items-center gap-3 mt-3">
                            <button type="submit" id="submitButton" class="submit-button-custom btn btn-primary">
                                Check Plagiarism
                            </button>
                            <!-- Reset Icon -->
                            <button type="button" id="resetButton"
                                class="reset-button-custom btn btn-outline-secondary" title="Reset Form">
                                <i class="fas fa-redo me-1"></i> Reset
                            </button>
                        </div>
                    </form>

                    <!-- Results Area -->
                    <div id="result" class="result-box-custom mt-5" style="display: none;">
                        <h5>Results:</h5>
                        <p class="mb-2"><strong>Similarity Percentage:</strong> <span id="similarityPercentage"
                                class="similarity-percentage-custom">0%</span></p>
                        <p id="wordStats" class="small text-muted mb-3"></p>
                        <p class="mb-1"><strong>Detailed Comparison:</strong></p>
                        <div class="small mb-2 text-muted">
                            <span class="me-3">Normal: Matched</span>
                            <span class="text-danger fw-bold me-3">Red: First content only</span>
                            <span class="text-success fw-bold">Green: Second content only</span>
                        </div>
                        <div id="comparisonResult" class="comparison-result-custom">
                            No result yet. Please submit two contents above.
                        </div>
                    </div>
                </div>

                <!-- Right Column - Instructions -->
                <div class="col-lg-4">
                    <div class="instruction-box-custom w-100">
                        <h5 class="mb-3">
                            Let's get started.
                        </h5>
                        <ol class="ps-4">
                            <li>Add your text or upload a file (TXT, PDF, DOCX).</li>
                            <li>Click the "Check Plagiarism" button.</li>
                            <li>Review the results for similarity percentage and highlighted differences.</li>
                        </ol>
                        <p class="text-muted mt-3">
                            Our tool helps detect copied or paraphrased content while preserving your privacy.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

@push('scripts')
    <script src="https://unpkg.com/mammoth@1.4.13/build/mammoth.browser.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.11.338/pdf.min.js"></script>
    <script>
        if (typeof pdfjsLib !== 'undefined') {
            pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.11.338/pdf.worker.min.js';
        }

        document.addEventListener("DOMContentLoaded", function() {
            const form = document.getElementById('plagiarismForm');
            const submitButton = document.getElementById('submitButton');
            const formAlert = document.getElementById('formAlert');
            const resultBox = document.getElementById('result');
            const comparisonContainer = document.getElementById('comparisonResult');
            const similarityElement = document.getElementById('similarityPercentage');
            const wordStatsElement = document.getElementById('wordStats');

            function showError(message) {
                formAlert.textContent = message;
                formAlert.classList.remove('d-none');
            }

            function clearError() {
                formAlert.textContent = '';
                formAlert.classList.add('d-none');
            }

            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                clearError();

                const text1 = document.getElementById('text1').value.trim();
                const text2 = document.getElementById('text2').value.trim();
                const file1 = document.getElementById('file1').files[0];
                const file2 = document.getElementById('file2').files[0];

                submitButton.disabled = true;
                const originalBtnText = submitButton.textContent;
                submitButton.textContent = 'Analyzing...';

                try {
                    const content1 = text1 || (file1 ? await readFile(file1) : '');
                    const content2 = text2 || (file2 ? await readFile(file2) : '');

                    if (!content1.trim() || !content2.trim()) {
                        showError("Please enter text or upload a valid file for both contents.");
                        return;
                    }

                    const similarity = calculateSimilarity(content1, content2);
                    const percentage = Math.round(similarity * 100);

                    similarityElement.textContent = percentage + '%';
                    similarityElement.style.color = percentage > 50 ? '#dc3545' : '#28a745';

                    const words1 = tokenizeWords(content1);
                    const words2 = tokenizeWords(content2);
                    wordStatsElement.textContent = `First content: ${words1.length} words | Second content: ${words2.length} words`;

                    renderDiff(words1, words2, comparisonContainer);
                    resultBox.style.display = 'block';
                } catch (err) {
                    showError(err.message || 'Unable to process one of the selected files.');
                } finally {
                    submitButton.disabled = false;
                    submitButton.textContent = originalBtnText;
                }
            });

            async function readFile(file) {
                const fileName = file.name.toLowerCase();

                if (fileName.endsWith('.doc')) {
                    throw new Error("Legacy .doc files are not supported in browser. Please convert to .docx, .pdf, or .txt.");
                }

                const arrayBuffer = await file.arrayBuffer();

                if (file.type === 'application/pdf' || fileName.endsWith('.pdf')) {
                    return extractTextFromPDF(arrayBuffer);
                }

                if (fileName.endsWith('.docx')) {
                    if (typeof mammoth === 'undefined') {
                        throw new Error("DOCX parser failed to load. Please refresh the page or paste the text directly.");
                    }
                    const docxResult = await mammoth.convertToText({ arrayBuffer });
                    return (docxResult.value || '').trim();
                }

                if (file.type === 'text/plain' || fileName.endsWith('.txt')) {
                    return new TextDecoder('utf-8').decode(arrayBuffer).trim();
                }

                throw new Error(`Unsupported file format (${file.name}). Please upload a TXT, PDF, or DOCX file.`);
            }

            async function extractTextFromPDF(data) {
                if (typeof pdfjsLib === 'undefined') {
                    throw new Error("PDF parser failed to load. Please refresh the page or paste the text directly.");
                }

                const typedArray = new Uint8Array(data);
                const pdf = await pdfjsLib.getDocument({ data: typedArray }).promise;
                const pages = [];

                for (let i = 1; i <= pdf.numPages; i++) {
                    const page = await pdf.getPage(i);
                    const textContent = await page.getTextContent();
                    pages.push(textContent.items.map(item => item.str).join(' '));
                }

                return pages.join(' ').trim();
            }

            function tokenizeWords(str) {
                return str.trim().split(/\s+/).filter(Boolean);
            }

            function normalizeWord(word) {
                return word.toLowerCase().replace(/^[^\p{L}\p{N}]+|[^\p{L}\p{N}]+$/gu, '');
            }

            function calculateSimilarity(str1, str2) {
                const set1 = new Set(tokenizeWords(str1).map(normalizeWord).filter(Boolean));
                const set2 = new Set(tokenizeWords(str2).map(normalizeWord).filter(Boolean));
                if (set1.size === 0 || set2.size === 0) {
                    return 0;
                }

                let intersection = 0;
                for (const token of set1) {
                    if (set2.has(token)) {
                        intersection++;
                    }
                }
                const union = new Set([...set1, ...set2]).size;
                return union === 0 ? 0 : intersection / union;
            }

            function appendToken(fragment, text, className = '') {
                const span = document.createElement('span');
                if (className) {
                    span.className = className;
                }
                span.textContent = text;
                fragment.appendChild(span);
                fragment.appendChild(document.createTextNode(' '));
            }

            function renderDiff(wordsA, wordsB, container) {
                container.textContent = '';
                const fragment = document.createDocumentFragment();

                // Use LCS word diff for typical essays/documents, with bounded fallback for very large inputs
                if (wordsA.length * wordsB.length <= 250000) {
                    const n = wordsA.length;
                    const m = wordsB.length;
                    const dp = Array.from({ length: n + 1 }, () => new Uint16Array(m + 1));

                    for (let i = n - 1; i >= 0; i--) {
                        const normA = normalizeWord(wordsA[i]);
                        for (let j = m - 1; j >= 0; j--) {
                            if (normA === normalizeWord(wordsB[j])) {
                                dp[i][j] = dp[i + 1][j + 1] + 1;
                            } else {
                                dp[i][j] = dp[i + 1][j] >= dp[i][j + 1] ? dp[i + 1][j] : dp[i][j + 1];
                            }
                        }
                    }

                    let i = 0;
                    let j = 0;
                    while (i < n && j < m) {
                        if (normalizeWord(wordsA[i]) === normalizeWord(wordsB[j])) {
                            appendToken(fragment, wordsA[i]);
                            i++;
                            j++;
                        } else if (dp[i + 1][j] >= dp[i][j + 1]) {
                            appendToken(fragment, wordsA[i], 'text-danger fw-bold');
                            i++;
                        } else {
                            appendToken(fragment, wordsB[j], 'text-success fw-bold');
                            j++;
                        }
                    }

                    while (i < n) {
                        appendToken(fragment, wordsA[i++], 'text-danger fw-bold');
                    }
                    while (j < m) {
                        appendToken(fragment, wordsB[j++], 'text-success fw-bold');
                    }
                } else {
                    const setB = new Set(wordsB.map(normalizeWord));
                    const setA = new Set(wordsA.map(normalizeWord));
                    for (const word of wordsA) {
                        appendToken(fragment, word, setB.has(normalizeWord(word)) ? '' : 'text-danger fw-bold');
                    }
                    for (const word of wordsB) {
                        if (!setA.has(normalizeWord(word))) {
                            appendToken(fragment, word, 'text-success fw-bold');
                        }
                    }
                }

                container.appendChild(fragment);
            }

            function handleFileInput(inputId, placeholderId) {
                const input = document.getElementById(inputId);
                const placeholder = document.getElementById(placeholderId);

                input.addEventListener('change', function() {
                    clearError();
                    if (this.files && this.files.length > 0) {
                        placeholder.textContent = this.files[0].name;
                    } else {
                        placeholder.textContent = 'No file chosen';
                    }
                });
            }

            handleFileInput('file1', 'file1-placeholder');
            handleFileInput('file2', 'file2-placeholder');

            document.getElementById('resetButton').addEventListener('click', function() {
                clearError();
                document.getElementById('text1').value = '';
                document.getElementById('text2').value = '';
                document.getElementById('file1').value = '';
                document.getElementById('file2').value = '';
                resultBox.style.display = 'none';
                comparisonContainer.textContent = '';
                document.getElementById('file1-placeholder').textContent = 'No file chosen';
                document.getElementById('file2-placeholder').textContent = 'No file chosen';
            });
        });
    </script>
@endpush
</x-guest-layout>
