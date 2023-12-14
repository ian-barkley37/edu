
export const name = "YouTubePlugin"; // Plugin name

export function execute(textData) {
  // Regular expression to match YouTube video URLs
  const youtubeRegex = /(?:https?:\/\/)?(?:www\.)?(?:youtube\.com|youtu\.be)\/(?:watch\?v=|v\/|embed\/|watch\?.+&v=)?([\w_-]+)(?:\S+)?/g;

  const replacedText = textData.replace(youtubeRegex, (match, videoId) => {
    if (videoId) {
      // Generate the YouTube embed HTML
      return `
        <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden;">
          <iframe
            src="https://www.youtube.com/embed/${videoId}"
            frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
            allowfullscreen
            style="position: absolute; width: 100%; height: 100%; left: 0; top: 0;"
          ></iframe>
        </div>
      `;
    } else {
      return match; // Return the original link if no video ID is found
    }
  });

  return replacedText;
}
