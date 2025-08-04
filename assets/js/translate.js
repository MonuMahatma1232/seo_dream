 // Load Google Translate API script
 function loadGoogleTranslateScript() {
    const googleTranslateScript = document.createElement('script');
    googleTranslateScript.type = 'text/javascript';
    googleTranslateScript.src = '//translate.google.com/translate_a/element.js?cb=initGoogleTranslate';
    document.body.appendChild(googleTranslateScript);
}

// Initialize Google Translate
function initGoogleTranslate() {
    new google.translate.TranslateElement(
        {
            pageLanguage: 'en',
            includedLanguages: 'en,zh-TW',
            layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
            autoDisplay: false
        },
        'google_translate_element'
    );
}

// Function to trigger language translation
function translateTo(lang)
{
    const frame = document.querySelector('iframe.goog-te-menu-frame');
    if (!frame) {
        alert('Translator is still loading. Please try again.');
        return;
    }

    const innerFrame = frame.contentDocument || frame.contentWindow.document;
    const langOptions = innerFrame.querySelectorAll('.goog-te-menu2-item span.text');

    langOptions.forEach((option) => {
        if (option.innerText.includes(lang === 'en' ? 'English' : 'Chinese (Traditional)')) {
            option.click();
        }
    });
}

// Load the script when the page loads
loadGoogleTranslateScript();
