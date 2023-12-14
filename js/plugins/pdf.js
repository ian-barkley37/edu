export const name = "PDFPlugin"; // Plugin name

async function loadJsPDF() {
  return new Promise((resolve, reject) => {
    // Check if jsPDF is already loaded
    if (typeof jsPDF !== 'undefined') {
      resolve();
    } else {
      // Dynamically load jsPDF from the CDN
      const script = document.createElement("script");
      script.src = "https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js";
      script.onload = resolve;
      script.onerror = reject;
      document.body.appendChild(script);
    }
  });
}

export async function execute(textData) {
  // Regular expression to match [PDF]...[/PDF] tags
  const pdfRegex = /\[PDF\](.*?)\[\/PDF\]/g;

  await loadJsPDF(); // Wait for jsPDF to be loaded

  let replacedText = textData;
  let replaced = false; // Track if any replacements were made

  // Find all matches of [PDF]...[/PDF] tags
  const matches = textData.matchAll(pdfRegex);

  for (const match of matches) {
    const pdfContent = match[1]; // Extract content between [PDF] and [/PDF]

    // Create a jsPDF instance
    const doc = new jsPDF();
    doc.text(pdfContent, 10, 10);

    // Generate a unique file name for the PDF
    const timestamp = new Date().getTime();
    const pdfFilename = `document_${timestamp}.pdf`;

    // Create a Blob containing the PDF data
    const pdfBlob = doc.output("blob");

    // Create a data URL for the Blob
    const pdfDataUrl = URL.createObjectURL(pdfBlob);

    // Create HTML for the download link
    const downloadLinkHtml = `<a href="${pdfDataUrl}" download="${pdfFilename}">Download PDF</a>`;

    // Replace the [PDF][/PDF] tag with the download link HTML
    replacedText = replacedText.replace(match[0], downloadLinkHtml);
    replaced = true; // Mark that a replacement was made
  }

  return replaced ? replacedText : textData; // Return replacedText if replaced, otherwise return the original text
}
