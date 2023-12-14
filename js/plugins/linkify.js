export const name = "LinkifyPlugin"; // Plugin name

export function execute(textData) {
    let replaced = false; // Track if any replacements were made
  if (typeof textData !== "string") {
    return textData; // Return the original input if it's not a string
  }

  // Regular expression to match URLs starting with http:// or https://
  const urlRegex = /https?:\/\/[^\s/$.?#].[^\s]*/g;

  const replacedText = textData.replace(urlRegex, (url) => {
    return `<a href="${url}" target="_blank" rel="noopener noreferrer">${url}</a>`;
    replaced = true; // Mark that a replacement was made
    console.log("link was found")
  });

  return replaced ? replacedText : textData; // Return replacedText if replaced, otherwise return the original text
}
