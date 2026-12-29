document.addEventListener('click', async function (event) {
    const button = event.target.closest('.azrcrv-lig-copy-btn');
    if (!button) return;
    const output = button.closest('.azrcrv-lig-paragraph');
    const status = output.querySelector('.azrcrv-lig-copy-status');
    const paragraphs = output.querySelectorAll('.azrcrv-lig-paragraph-text');
    try {
        await navigator.clipboard.writeText(Array.from(paragraphs, p => p.textContent).join('\n\n'));
        status.textContent = azrcrvLigStrings.copied;
    } catch (error) {
        status.textContent = azrcrvLigStrings.failed;
        const range = document.createRange();
        range.selectNodeContents(output.querySelector('.azrcrv-lig-all-paragraphs'));
        const selection = window.getSelection();
        if (selection) { selection.removeAllRanges(); selection.addRange(range); }
    }
});
