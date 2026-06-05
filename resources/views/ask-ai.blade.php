<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ask EJAI</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(180deg, #f8fbff, #ffffff);
        }

        .header-box {
            background: #fff;
            border-radius: 20px;
            padding: 30px 25px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            margin-top: 40px;
        }

        .logo-center img {
            width: 140px;
        }

        .search-wrapper {
            max-width: 700px;
            margin: 20px auto 0;
            position: relative;
        }

        .pretty-input {
            font-size: 16px;
            padding: 18px 55px 18px 22px;
            border-radius: 50px;
            border: 1px solid #e2e2e2;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
        }

        .pretty-input:focus {
            border-color: #fbb01b;
            box-shadow: 0 12px 35px rgba(251, 172, 27, 0.4);
            outline: none;
        }

        .ai-btn {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            background: linear-gradient(135deg, #fbb01b, #ff9800);
            border: none;
            border-radius: 50px;
            padding: 10px 22px;
            font-weight: 600;
            box-shadow: 0 8px 22px rgba(251, 172, 27, 0.45);
            transition: all 0.3s ease;
        }

        .ai-btn:hover {
            transform: translateY(-50%) translateY(-2px);
            box-shadow: 0 12px 28px rgba(251, 172, 27, 0.6);
        }

        @media (max-width: 576px) {
            .logo-center img {
                width: 120px;
            }

            .pretty-input {
                padding: 16px 20px;
            }

            .ai-btn {
                position: static;
                width: 100%;
                margin-top: 12px;
                transform: none;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="header-box text-center">

            <div class="logo-center">
                <a href="{{ url('/') }}" title="EducationJi Home">
                    <img src="{{ asset('assets/logo.webp') }}" alt="EducationJi Logo">
                </a>
            </div>

            <form id="aiForm" class="search-wrapper-slider">
                        @csrf
                        <input type="text" id="user_text" name="user_text"
                            class="form-control pretty-input-slider my-5"style="    font-size: 16px;
                                                            padding: 20px 55px 18px 22px;
                                                            border-radius: 50px;
                                                            
                                                            border: 1px solid #e2e2e2;
                                                            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);"
                            placeholder="🔍 Search For Your Educational Support..." required>

                        <button type="submit" id="submitBtn" class="btn ai-btn-slider text-dark"
                            style="background: rgb(251, 172, 27);
                                font-weight: 600;
                                border-radius: 30px;
                                padding: 6px 20px;
                                margin: 1px;
                                box-shadow: 0 6px 25px rgba(251, 172, 27, 0.6);">
                            ✨ Ask EJ AI
                        </button>
                    </form>
                    <div id="loader" style="display:none; text-align:center; margin-top:30px;">
                        <div class="spinner-border text-warning"></div>
                        <p class="text-dark mt-2"> Processing...</p>
                    </div>


                <div id="answerWrapper" style="display: none;">
                            <div class="exam-pattern-cards mt-3">
                                <div class="card-row" id="responseText" style="line-height: 1.6; font-size: 15px;">
                                </div>
                            </div>
                        </div>
        </div>

    </div>

        <script>
        document.getElementById('aiForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const textInput = document.getElementById('user_text');
            const submitBtn = document.getElementById('submitBtn');
            const loader = document.getElementById('loader');
            const responseText = document.getElementById('responseText');
            const answerWrapper = document.getElementById('answerWrapper');

            loader.style.display = 'block';
            submitBtn.disabled = true;
            answerWrapper.style.display = 'none';
            responseText.innerHTML = '';

            try {
                const response = await fetch("{{ route('ask.ai') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        user_text: textInput.value
                    })
                });

                const data = await response.json();

                loader.style.display = 'none';
                submitBtn.disabled = false;

                if (data.answer) {

                    answerWrapper.style.display = 'block';

                    typeEffect(responseText, data.answer);

                    answerWrapper.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }
            } catch (error) {
                loader.style.display = 'none';
                submitBtn.disabled = false;
                alert("Sorry, connection slow hai. Dobara try karein.");
            }
        });

        function typeEffect(element, text) {
            let i = 0;
            element.innerHTML = "";
            const timer = setInterval(() => {
                if (i < text.length) {
                    if (text.charAt(i) === "\n") {
                        element.innerHTML += "<br>";
                    } else {
                        element.innerHTML += text.charAt(i);
                    }
                    i++;
                } else {
                    clearInterval(timer);
                }
            }, 5);
        }
    </script>

</body>

</html>
