// Initialize Howler.js sound object
const backgroundMusic = new Howl({
  src: ['https://thegifty.in/wp-content/uploads/2025/05/Sarkaru-Vaari-Paata-Love-BGM-Kalavathi-Flute-BGM.mp3'], // Replace with your actual audio file
  loop: true,
  volume: 0.5,
  preload: true,
  html5: true, // This helps with mobile playback
  autoplay: true // Try to autoplay (may be blocked by browser)
});

// DOM elements
const audioButton = document.getElementById('audioButton');
const audioIcon = document.getElementById('audioIcon');

// Audio state
let isPlaying = false;

// Function to update the audio icon
function updateAudioIcon() {
  // Clear existing icon
  audioIcon.innerHTML = '';
  
  // Create new SVG icon based on audio state
  const iconSVG = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
  iconSVG.setAttribute('xmlns', 'http://www.w3.org/2000/svg');
  iconSVG.setAttribute('width', '20');
  iconSVG.setAttribute('height', '20');
  iconSVG.setAttribute('viewBox', '0 0 24 24');
  iconSVG.setAttribute('fill', 'none');
  iconSVG.setAttribute('stroke', 'currentColor');
  iconSVG.setAttribute('stroke-width', '2');
  iconSVG.setAttribute('stroke-linecap', 'round');
  iconSVG.setAttribute('stroke-linejoin', 'round');
  
  if (isPlaying) {
    // Volume icon (sound on)
    const polygon = document.createElementNS('http://www.w3.org/2000/svg', 'polygon');
    polygon.setAttribute('points', '11 5 6 9 2 9 2 15 6 15 11 19 11 5');
    iconSVG.appendChild(polygon);
    
    const path1 = document.createElementNS('http://www.w3.org/2000/svg', 'path');
    path1.setAttribute('d', 'M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07');
    iconSVG.appendChild(path1);
  } else {
    // Muted icon (sound off)
    const polygon = document.createElementNS('http://www.w3.org/2000/svg', 'polygon');
    polygon.setAttribute('points', '11 5 6 9 2 9 2 15 6 15 11 19 11 5');
    iconSVG.appendChild(polygon);
    
    const line = document.createElementNS('http://www.w3.org/2000/svg', 'line');
    line.setAttribute('x1', '23');
    line.setAttribute('y1', '9');
    line.setAttribute('x2', '17');
    line.setAttribute('y2', '15');
    iconSVG.appendChild(line);
    
    const line2 = document.createElementNS('http://www.w3.org/2000/svg', 'line');
    line2.setAttribute('x1', '17');
    line2.setAttribute('y1', '9');
    line2.setAttribute('x2', '23');
    line2.setAttribute('y2', '15');
    iconSVG.appendChild(line2);
  }
  
  audioIcon.appendChild(iconSVG);
}

// Function to toggle audio playback
function toggleAudio() {
  if (isPlaying) {
    backgroundMusic.pause();
  } else {
    backgroundMusic.play();
  }
  
  isPlaying = !isPlaying;
  updateAudioIcon();
}

// Attempt to autoplay when page loads
document.addEventListener('DOMContentLoaded', function() {
  // Try to play audio automatically
  backgroundMusic.play();
  
  // Check if audio actually started playing
  // Need to use a small timeout as Howler needs time to determine if playback started
  setTimeout(() => {
    isPlaying = backgroundMusic.playing();
    updateAudioIcon();
    
    // If autoplay was blocked, we'll show the muted icon
    if (!isPlaying) {
      console.log("Autoplay was prevented by the browser. User interaction required.");
    }
  }, 500);
});

// Backup attempt to play on first user interaction with the page
// This helps with browsers that block autoplay until user interaction
document.addEventListener('click', function firstInteraction() {
  if (!isPlaying) {
    backgroundMusic.play();
    isPlaying = backgroundMusic.playing();
    updateAudioIcon();
  }
  // Remove this listener after first interaction
  document.removeEventListener('click', firstInteraction);
}, { once: true });

// Add click event listener to audio button
audioButton.addEventListener('click', function(e) {
  e.stopPropagation(); // Prevent triggering document click
  toggleAudio();
});