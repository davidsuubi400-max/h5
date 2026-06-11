<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>🎵 Nursery Rhyme Weaver | Magical Rhyme Generator</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(145deg, #f9e7c2 0%, #f5d0a9 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', 'Comic Neue', 'Comic Neue', 'Comic Sans MS', 'Chalkboard SE', cursive, sans-serif;
            padding: 2rem 1.5rem;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* main storybook card */
        .rhyme-container {
            max-width: 850px;
            width: 100%;
            background: #fffef7;
            border-radius: 3rem;
            box-shadow: 0 25px 45px -10px rgba(0, 0, 0, 0.3), 0 10px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: all 0.2s ease;
            border: 2px solid #ffe1a0;
        }

        /* header with whimsical touches */
        .rhyme-header {
            background: #ffb347;
            background-image: radial-gradient(circle at 10% 30%, rgba(255,245,200,0.3) 2%, transparent 2.5%);
            background-size: 28px 28px;
            padding: 1.4rem 1.8rem;
            text-align: center;
            color: #2d1f00;
            border-bottom: 6px solid #ffdd99;
        }

        .rhyme-header h1 {
            font-size: 2rem;
            letter-spacing: 2px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .rhyme-header p {
            font-size: 0.9rem;
            opacity: 0.85;
            margin-top: 6px;
            font-weight: 500;
        }

        /* control panel */
        .control-panel {
            padding: 1.5rem 1.8rem;
            background: #fff5e8;
            display: flex;
            flex-wrap: wrap;
            gap: 1.2rem;
            border-bottom: 2px dashed #ffdec2;
            align-items: flex-end;
        }

        .input-group {
            flex: 1;
            min-width: 140px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .input-group label {
            font-weight: bold;
            color: #7a4c1c;
            font-size: 0.8rem;
            letter-spacing: 1px;
        }

        .input-group input, .input-group select {
            background: white;
            border: 2px solid #ffe0b5;
            padding: 10px 12px;
            border-radius: 60px;
            font-family: inherit;
            font-size: 0.9rem;
            outline: none;
            transition: 0.2s;
            color: #3b2a1f;
        }

        .input-group input:focus, .input-group select:focus {
            border-color: #ff9f4a;
            box-shadow: 0 0 0 3px rgba(255, 159, 74, 0.2);
        }

        .generate-btn {
            background: #f0803c;
            border: none;
            color: white;
            font-weight: bold;
            padding: 10px 26px;
            border-radius: 60px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: 0.2s;
            font-family: inherit;
            box-shadow: 0 4px 0 #9b4a1a;
            transform: translateY(-2px);
        }

        .generate-btn:active {
            transform: translateY(2px);
            box-shadow: 0 1px 0 #9b4a1a;
        }

        /* rhyme display area */
        .rhyme-card {
            padding: 2rem 2rem;
            background: #ffffff;
            min-height: 380px;
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
        }

        .rhyme-title {
            font-size: 1.7rem;
            font-weight: bold;
            background: linear-gradient(135deg, #e6a157, #c56e2c);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            border-left: 8px solid #ffb86b;
            padding-left: 18px;
            margin-bottom: 8px;
        }

        .rhyme-verses {
            background: #fefaf2;
            padding: 1.6rem;
            border-radius: 2rem;
            font-size: 1.1rem;
            line-height: 1.65;
            white-space: pre-line;
            font-family: 'Courier New', 'Segoe UI', monospace;
            color: #3c2a21;
            box-shadow: inset 0 1px 4px #0001, 0 2px 6px #ffe1b3;
            border: 1px solid #ffefcf;
        }

        .fun-icon {
            font-size: 1.4rem;
            vertical-align: middle;
        }

        .footer-note {
            background: #fff1e0;
            padding: 0.9rem;
            text-align: center;
            font-size: 0.7rem;
            color: #b97f4b;
            border-top: 1px solid #ffe0b5;
            font-style: italic;
        }

        .action-buttons {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            margin-top: 6px;
        }

        .copy-btn, .new-btn {
            background: #f2e1ce;
            border: none;
            padding: 8px 20px;
            border-radius: 40px;
            cursor: pointer;
            font-family: inherit;
            font-weight: 500;
            transition: 0.1s;
            color: #7a4c1c;
        }

        .copy-btn:hover, .new-btn:hover {
            background: #ffd8b5;
        }

        @media (max-width: 620px) {
            .control-panel {
                flex-direction: column;
                align-items: stretch;
            }
            .rhyme-title {
                font-size: 1.3rem;
            }
            .rhyme-verses {
                font-size: 0.9rem;
                padding: 1.2rem;
            }
        }

        /* sparkle animation */
        @keyframes gentlePop {
            0% { transform: scale(1); }
            50% { transform: scale(1.01); background: #fff5e6; }
        }
        .rhyme-verses {
            animation: gentlePop 0.3s ease;
        }
    </style>
</head>
<body>

<div class="rhyme-container">
    <div class="rhyme-header">
        <h1>
            <span>🐣</span> Nursery Rhyme Weaver <span>🌈</span>
        </h1>
        <p>✨ spin a custom, sing-song rhyme in seconds ✨</p>
    </div>

    <div class="control-panel">
        <div class="input-group">
            <label>🎈 Main Theme / Topic</label>
            <input type="text" id="themeInput" placeholder="e.g., rainbow, bedtime, space, jungle" value="friendly dragon">
        </div>
        <div class="input-group">
            <label>🐇 Character or Animal</label>
            <input type="text" id="characterInput" placeholder="e.g., bunny, fairy, robot cat" value="a tiny mouse">
        </div>
        <div class="input-group">
            <label>🎵 Mood</label>
            <select id="moodSelect">
                <option value="playful">Playful & Bouncy</option>
                <option value="gentle">Gentle & Sleepy</option>
                <option value="silly">Silly & Wacky</option>
                <option value="magical">Magical & Dreamy</option>
            </select>
        </div>
        <button class="generate-btn" id="generateBtn">✨ Weave a Rhyme ✨</button>
    </div>

    <div class="rhyme-card">
        <div class="rhyme-title" id="rhymeTitle">🌟 A Magical Rhyme 🌟</div>
        <div class="rhyme-verses" id="rhymeText">
            Once upon a twinkling star,<br>
            a little rhyme was waiting far...<br>
            Click the button above to create your own nursery rhyme!
        </div>
        <div class="action-buttons">
            <button class="copy-btn" id="copyBtn">📋 Copy Rhyme</button>
            <button class="new-btn" id="newIdeaBtn">🎲 Random Surprise</button>
        </div>
    </div>
    <div class="footer-note">
        🌼 Every rhyme is freshly generated — perfect for bedtime, classrooms, or giggles!
    </div>
</div>

<script>
    // ---------- CREATIVE RHYME GENERATOR ENGINE ----------
    // instead of AI API, we use a pattern-based + randomized template engine
    // but with rich vocabulary and rhyme awareness, making it feel "intelligent" and unique
    
    // Rhyme bank: structure with opening, middle, ending, rhyme pairs
    const rhymeTemplates = {
        playful: {
            opening: [
                "Oh what a {adjective} day to play,", "Hop and skip and sing hooray!",
                "With a giggle and a jump so high,", "Dancing {character} under the sky,"
            ],
            middle: [
                "They twirled around the {place} tree,", "A {adjective} friend as merry as can be.",
                "Tiddly wink and a tappy tap,", "Wearing a bright and shiny cap.",
                "They bounced on clouds of cotton fluff,", "That's never, ever quite enough!"
            ],
            ending: [
                "So {character} laughed the day away,", "And {character} promised they would stay,",
                "With a {adjective} cheer and a happy snore,", "They’ll come back to play once more!"
            ],
            places: ["sunny meadow", "twisted toadstool", "rainbow slide", "jellybean hill", "bouncy castle"],
            adjectives: ["jolly", "wiggly", "sparkly", "cheerful", "bouncy", "fuzzy"],
            rhymePairs: [
                ["fun", "sun"], ["play", "away"], ["jump", "thump"], ["spin", "grin"],
                ["hop", "stop"], ["twirl", "pearl"], ["dance", "prance"], ["giggle", "wiggle"]
            ]
        },
        gentle: {
            opening: [
                "Hush now little {character} dear,", "The moon is shining, soft and clear.",
                "Close your eyes and drift so low,", "Where sleepy rivers gently flow.",
                "A silver star begins to gleam,", "Woven softly in a dream."
            ],
            middle: [
                "{character} nestles in the hay,", "Stars are blinking 'cross the Milky Way.",
                "The wind hums low a lullaby,", "Cotton clouds float slowly by.",
                "Softest pillows made of moss,", "Counting dewdrops, never cross."
            ],
            ending: [
                "So snuggle close and drift away,", "Sweet {character}, it's the end of day.",
                "Dream of meadows, dream of streams,", "Wrapped in tender, moonlit beams."
            ],
            places: ["mossy glen", "quiet burrow", "whispering woods", "cloudy nest", "silver pond"],
            adjectives: ["tender", "soft", "gentle", "dreamy", "peaceful", "calm"],
            rhymePairs: [
                ["star", "far"], ["moon", "soon"], ["hush", "blush"], ["sleep", "deep"],
                ["dream", "beam"], ["night", "light"], ["rest", "best"]
            ]
        },
        silly: {
            opening: [
                "Wibble wobble, wibble woo,", "Flippity flop, what will {character} do?",
                "Silly goose and pickle toes,", "A wacky {character} with a funny nose!",
                "One fine morning, oh my days,", "{character} danced in funny ways."
            ],
            middle: [
                "They wore a hat made of jellyfish,", "And taught a frog to wash a dish!",
                "Flooby dooby, skippy zap,", "Rolling like a pancake flap.",
                "Shoes on ears and socks on head,", "Jumping on a bouncing bed!"
            ],
            ending: [
                "Silly {character} wiggled home,", "Underneath a purple gnome.",
                "And if you laugh, don't be shy —", "Silly things can make you fly!",
                "Hee hee ha! The fun won't stop,", "Silly {character} goes flip-flop!"
            ],
            places: ["pickle park", "spaghetti sea", "marshmallow mountain", "socks drawer", "upside-down town"],
            adjectives: ["zany", "goofy", "wobbly", "frantic", "squiggly", "loony"],
            rhymePairs: [
                ["silly", "willy"], ["noodle", "poodle"], ["flip", "zip"], ["wiggle", "jiggle"],
                ["fuzzy", "buzzy"], ["snort", "sport"], ["goop", "soup"]
            ]
        },
        magical: {
            opening: [
                "By the light of a fairy spark,", "{character} glimmers in the dark.",
                "Enchanted woods with silver dust,", "Wishes hidden in moonlit rust.",
                "A little spell, a twist of air,", "Magic shimmers everywhere."
            ],
            middle: [
                "They found a wand of starlight bright,", "And rode a unicorn through the night.",
                "Pixie dust on cobweb lace,", "Smiles reflected on a magic face.",
                "Whispering charms to clouds above,", "Filling all the world with love."
            ],
            ending: [
                "So if you ever feel the glow,", "Magic seeds are yours to sow.",
                "Close your eyes and count to three,", "A sprinkle of wonder sets you free.",
                "{character} flies on golden wings,", "Hear the magic when it sings."
            ],
            places: ["starlit clearing", "crystal cave", "moonbeam meadow", "fairy ring", "whispering waterfall"],
            adjectives: ["enchanted", "mystical", "glittering", "etheral", "luminous", "sparkling"],
            rhymePairs: [
                ["spell", "well"], ["wish", "fish"], ["dream", "gleam"], ["star", "afar"],
                ["glow", "below"], ["charm", "arm"], ["moon", "soon"]
            ]
        }
    };

    // Helper: random element from array
    function randomItem(arr) {
        return arr[Math.floor(Math.random() * arr.length)];
    }

    // Replace placeholders in text
    function fillText(text, character, themeWord, moodData) {
        let result = text.replace(/{character}/g, character);
        result = result.replace(/{adjective}/g, randomItem(moodData.adjectives));
        result = result.replace(/{place}/g, randomItem(moodData.places));
        // optional theme mention: if theme word exists, we can sprinkle it
        if (themeWord && themeWord.trim() !== "") {
            // sometimes add theme as a little twist: replace {theme} if exists, or randomly incorporate
            if (result.includes("{theme}")) {
                result = result.replace(/{theme}/g, themeWord);
            } else if (Math.random() > 0.6) {
                // gently insert theme reference into an extra line if space permits
                // we'll not overcomplicate, but we can add a verse later
            }
        }
        return result;
    }

    // Build a complete rhyme from template with personality & rhyme pairs
    function generateCreativeRhyme(theme, character, moodKey) {
        const mood = rhymeTemplates[moodKey];
        if (!mood) return "✨ Once upon a twinkling thought, a rhyme could not be caught. ✨";
        
        // clean inputs
        let cleanTheme = theme.trim();
        if (cleanTheme === "") cleanTheme = "adventure";
        let cleanChar = character.trim();
        if (cleanChar === "") cleanChar = "a little creature";
        
        // fix a/an small grammar improvement for vowels
        const firstChar = cleanChar.toLowerCase()[0];
        if (firstChar === 'a' || firstChar === 'e' || firstChar === 'i' || firstChar === 'o' || firstChar === 'u') {
            // keep as is; but we handle special later
        }
        
        // pick random structure: 2-4 verses
        let openingLine = randomItem(mood.opening);
        let middleLine1 = randomItem(mood.middle);
        let middleLine2 = randomItem(mood.middle);
        // avoid duplicate lines (optional simple check)
        while (middleLine2 === middleLine1 && mood.middle.length > 1) {
            middleLine2 = randomItem(mood.middle);
        }
        let endingLine = randomItem(mood.ending);
        
        // also add random rhyme pair couplet for extra flavor
        let extraRhyme = randomItem(mood.rhymePairs);
        let extraCouplet = `With a ${extraRhyme[0]} and a ${extraRhyme[1]}, ${cleanChar} has so much fun!`;
        if (moodKey === 'gentle') {
            extraCouplet = `Gentle ${extraRhyme[0]}, gentle ${extraRhyme[1]}, ${cleanChar} dreams beneath the sun.`;
        } else if (moodKey === 'magical') {
            extraCouplet = `A ${extraRhyme[0]} spell, a ${extraRhyme[1]} gleam, magic sparkles in a dream.`;
        } else if (moodKey === 'silly') {
            extraCouplet = `${extraRhyme[0]} ${extraRhyme[1]}! What a silly sound, ${cleanChar} rolls right on the ground!`;
        } else {
            extraCouplet = `With a ${extraRhyme[0]} and a ${extraRhyme[1]}, ${cleanChar} says, "Let's play and run!"`;
        }
        
        // Replace placeholders in each section
        openingLine = fillText(openingLine, cleanChar, cleanTheme, mood);
        middleLine1 = fillText(middleLine1, cleanChar, cleanTheme, mood);
        middleLine2 = fillText(middleLine2, cleanChar, cleanTheme, mood);
        endingLine = fillText(endingLine, cleanChar, cleanTheme, mood);
        extraCouplet = fillText(extraCouplet, cleanChar, cleanTheme, mood);
        
        // incorporate theme spirit: if theme is mentioned, we might add a custom line about the theme
        let themeLine = "";
        if (cleanTheme.length > 1 && Math.random() > 0.3) {
            const themePhrases = [
                `And ${cleanTheme} danced in golden air,`,
                `With ${cleanTheme} magic everywhere,`,
                `A sprinkle of ${cleanTheme} bright and new,`,
                `${cleanTheme} dreams are coming true,`
            ];
            themeLine = randomItem(themePhrases);
            themeLine = themeLine.replace(/{theme}/g, cleanTheme);
        }
        
        // assemble final rhyme verses
        let verses = [];
        verses.push(openingLine);
        verses.push(middleLine1);
        if (themeLine) verses.push(themeLine);
        verses.push(middleLine2);
        verses.push(extraCouplet);
        verses.push(endingLine);
        
        // make sure it's formatted as a proper rhyme with line breaks
        let rhymeText = verses.join("\n");
        
        // Additional optional verse to close in a charming way
        if (moodKey === 'playful') {
            rhymeText += `\nHooray, hooray, what a day, ${cleanChar} wiggled all the way! 🎈`;
        } else if (moodKey === 'gentle') {
            rhymeText += `\nGoodnight, ${cleanChar}, sleep so deep, little promises to keep. 🌙`;
        } else if (moodKey === 'silly') {
            rhymeText += `\nFiddly dee, what a goof! ${cleanChar} jumped on the roof! 🦩`;
        } else if (moodKey === 'magical') {
            rhymeText += `\n✨ And magic lingers, soft and true, ${cleanChar} shines in every hue. ✨`;
        }
        
        return rhymeText;
    }
    
    // create a cute title based on mood, theme and character
    function generateTitle(theme, character, moodKey) {
        let moodPrefix = "";
        if (moodKey === "playful") moodPrefix = "The Bouncy Ballad of";
        else if (moodKey === "gentle") moodPrefix = "Lullaby for";
        else if (moodKey === "silly") moodPrefix = "The Giggle-Stomp Rhyme of";
        else moodPrefix = "Enchanted Verses of";
        
        let charDisplay = character.trim();
        if (charDisplay === "") charDisplay = "a Little Star";
        let themeDisplay = theme.trim();
        if (themeDisplay !== "") {
            return `${moodPrefix} ${charDisplay} & the ${themeDisplay} Adventure 🌟`;
        }
        return `${moodPrefix} ${charDisplay} 🌈`;
    }
    
    // MAIN render function
    function generateRhyme() {
        const themeRaw = document.getElementById('themeInput').value;
        const characterRaw = document.getElementById('characterInput').value;
        const moodValue = document.getElementById('moodSelect').value; // playful, gentle, silly, magical
        
        let theme = themeRaw === "" ? "twinkling adventure" : themeRaw;
        let character = characterRaw === "" ? "a tiny mouse" : characterRaw;
        
        const rhymeContent = generateCreativeRhyme(theme, character, moodValue);
        const titleText = generateTitle(theme, character, moodValue);
        
        document.getElementById('rhymeTitle').innerHTML = `🎵 ${titleText} 🎵`;
        const rhymeElement = document.getElementById('rhymeText');
        rhymeElement.innerHTML = rhymeContent.replace(/\n/g, '<br>');
        
        // add animation flash
        rhymeElement.style.animation = 'none';
        setTimeout(() => { rhymeElement.style.animation = 'gentlePop 0.3s ease'; }, 5);
    }
    
    // random surprise: pick random theme from fun list + random animal + random mood
    const surpriseThemes = ["rainbow pancake", "moon cheese", "giggling waterfall", "bouncing comet", "candy cloud", "sleepy sunflower", "dancing spoon", "whistling kettle", "jumping shadow", "friendly robot"];
    const surpriseChars = ["a fluffy sheep", "a button-eyed bear", "a giggling frog", "a pocket witch", "a tiny teacup", "a sneaky squirrel", "a wise old cat", "a polka-dot monster", "a chirpy sparrow"];
    
    function randomSurprise() {
        const randTheme = randomItem(surpriseThemes);
        const randChar = randomItem(surpriseChars);
        const moods = ["playful", "gentle", "silly", "magical"];
        const randMood = randomItem(moods);
        
        document.getElementById('themeInput').value = randTheme;
        document.getElementById('characterInput').value = randChar;
        document.getElementById('moodSelect').value = randMood;
        generateRhyme();
    }
    
    // copy rhyme to clipboard
    function copyRhyme() {
        const rhymeTextElem = document.getElementById('rhymeText');
        let rawText = rhymeTextElem.innerText;
        const title = document.getElementById('rhymeTitle').innerText.replace(/[🎵]/g, '').trim();
        const fullRhyme = `${title}\n\n${rawText}`;
        navigator.clipboard.writeText(fullRhyme).then(() => {
            const copyBtn = document.getElementById('copyBtn');
            const originalText = copyBtn.innerHTML;
            copyBtn.innerHTML = '✅ Copied!';
            setTimeout(() => {
                copyBtn.innerHTML = originalText;
            }, 2000);
        }).catch(() => {
            alert("Could not copy, but you can select text manually ✨");
        });
    }
    
    // event listeners
    document.getElementById('generateBtn').addEventListener('click', generateRhyme);
    document.getElementById('copyBtn').addEventListener('click', copyRhyme);
    document.getElementById('newIdeaBtn').addEventListener('click', randomSurprise);
    
    // generate an initial adorable rhyme on page load
    window.addEventListener('DOMContentLoaded', () => {
        // set default nice values
        if (document.getElementById('themeInput').value === "friendly dragon") {
            // keep default
        }
        generateRhyme();
    });
</script>
</body>
</html>