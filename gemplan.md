Migration Plan: PHP to TypeScript Casino Server
Phase 1: Project Initialization & Infrastructure
Goal: Establish the TypeScript environment and logging utilities before migrating core logic.

Environment Setup

Initialize a Node.js project (npm init).

Install TypeScript and ts-node for execution.

Agent Instruction: Configure tsconfig.json with strict: true and esModuleInterop: true.

Directory Structure: Create a structure mimicking the PHP namespace:

Plaintext

src/
├── Games/
│   ├── Models/
│   ├── Common/      (For Log, GameReel)
│   ├── Slots/       (BaseSlotSettings, SlotSettings)
│   └── Games/       (Specific game logic e.g., CreatureFromTheBlackLagoon)
Convert Games/Log.php

Task: Create src/Games/Common/Log.ts.

Agent Instruction: Implement a static Log class. Use console.error (to write to stderr as the PHP version does) to ensure logs do not pollute the stdout JSON response stream. Add timestamps and log levels (INFO, ERROR, DEBUG).

Convert Games/GameReel.php

Task: Create src/Games/Common/GameReel.ts.

Logic: Port the string parsing logic (key=val1,val2) exactly.

Data Structure: The PHP version uses associative arrays for reelsStrip and reelsStripBonus. In TS, map this to an interface:

TypeScript

interface ReelStrips { [key: string]: string[] }
Phase 2: Stateless Models (Games/Models/)
Goal: Port the data entities and the "Change Tracking" mechanism.

Context: The PHP models use __construct to ingest JSON and getChanges() to track modifications for the database. This pattern must be preserved.

Abstract Base Model

Task: Create src/Games/Models/BaseModel.ts.

Logic: Since User, Game, and Shop all share originalData, changedData, and isModified, create a base class or a generic Handler to manage this state tracking to avoid code duplication.

Convert User.php

Task: Create src/Games/Models/User.ts.

Interfaces: Define IUserData interface matching the JSON structure (id, balance, session, etc.).

Logic: Implement increment(field, amount) and the logic that detects changes to the nested shop object (currency tracking).

Convert Game.php

Task: Create src/Games/Models/Game.ts.

Interfaces: Define IGameData interface.

Complexity: This class contains massive static configuration arrays ($values, $jp_config).

Agent Instruction:

Move the static configurations ($values) to a separate config file or static readonly property to keep the class clean.

Port get_lines_percent_config logic carefully. PHP's array handling here is dense; ensure TS loop logic matches exactly.

Implement get_gamebank and setGameBank.

Convert Remaining Models

Shop.ts, JPG.ts, UserStatus.ts, StatGame.ts.

Agent Instruction: These are smaller data containers. Ensure types are strict.

Phase 3: The Engine (Games/BaseSlotSettings.php)
Goal: Port the core slot machine logic, banking, and session management.

Critical: This is the most complex file. It bridges the Models and the specific Game Logic.

Class Structure & Dependencies

Task: Create src/Games/Slots/BaseSlotSettings.ts.

Dependencies: Import the TS Models created in Phase 2.

Agent Instruction: Instead of PHP's magic __get for accessing gameData, explicitly define the state objects.

Serialization Logic (safeUnserialize)

Challenge: The PHP code uses unserialize(). Node.js does not natively support PHP serialization strings.

Decision: The architecture README states models are instantiated from JSON.

Agent Instruction:

If the incoming data from the "TypeScript Server" mentioned in the README is already JSON, simply use JSON.parse.

If the database still stores PHP serialized strings, install a library like php-serialize or php-parser for Node.js to read legacy sessions. Assume JSON for internal state moving forward.

Core Methods to Port

SetBalance / GetBalance: Ensure floating-point precision is handled (use a math library or careful rounding, as JS floats can be imprecise).

SetBank / GetBank: Logic must handle slotState ('bonus', 'freespin') exactly as the PHP if statements do.

UpdateJackpots: Port the math logic for jsum and payJack.

GetSpinSettings: (Note: This method was called in Server.php but defined in the child SlotSettings in typical PHP structures, but check if it exists in Base).

SaveGameData: Maps the TS internal state back to the User.session string/object.

Reel Logic Integration

Integrate the GameReel class from Phase 1 to parse the reelStrips configuration passed into the constructor.

Phase 4: Game Implementation (Games/CreatureFromTheBlackLagoonNET/)
Goal: Port the specific game logic and the Response Builder.

Convert SlotSettings.php (Game Specific)

Task: Create src/Games/CreatureFromTheBlackLagoon/SlotSettings.ts.

Logic: Extend BaseSlotSettings. Add any game-specific overrides (like Paytable definitions or specific Reel Set getters).

Convert Server.php (The Controller)

Task: Create src/Games/CreatureFromTheBlackLagoon/Server.ts.

Structure: The PHP get($postData, &$slotSettings) method acts as a router.

Agent Instruction:

Create a method handleRequest(requestData: any, slotSettings: SlotSettings): Promise<string>.

Implement the switch statement: init, spin, freespin, bonus, paytable.

The "Spin" Logic (The Loop)

Complexity: The PHP code loops 2000 times to find a win within RTP limits (for ($i = 0; $i <= 2000; $i++)).

Agent Instruction: Port this simulation loop exactly.

Line Logic: The $linesId array (paylines) must be copied exactly.

Win Calculation: The nested loops checking reels['reel1'] against Paytable must be replicated.

Wilds/Scatters: Port the logic for "Overlay Wilds" and "Monster Health" specifically found in this game.

Response Builder (curReels string)

Critical: The client expects a specifically formatted URL-encoded string (e.g., &rs.i0.r.i0.syms=...).

Agent Instruction: Do not try to return JSON here. You must construct the string exactly as the PHP code does using concatenation or template literals. The frontend will fail if this format deviates.

Phase 5: Verification & Testing plan
Goal: Ensure the TS output matches PHP output.

Seed Testing

Task: Create a test script that instantiates the PHP logic and the TS logic with the exact same Random Number Generator (RNG) seed and Game Configuration.

Agent Instruction: Since standard Math.random() cannot be seeded easily in JS to match PHP's rand(), implement a simple seeded RNG (like Mersenne Twister) in the TS code for testing purposes, or hardcode the "Random Choices" temporarily to verify the Payline logic matches.

Output Comparison

Compare the final string output (the response field in the JSON) from PHP and TS. They must be identical for the same inputs (Bet amount, Lines, active Bonus state).

Common Pitfalls (Notes for Agents)
Associative Arrays: PHP uses $arr['key']. TS uses obj['key'] or map.get('key'). Be careful when iterating; PHP foreach ($arr as $k => $v) iterates keys. Ensure TS for...in or Object.entries is used correctly.

Type Casting: PHP often auto-casts strings to numbers ("100" * 1). TS will result in NaN or type errors. Use parseFloat() or Number() explicitly.

Reference Passing: PHP uses &$slotSettings to modify the object in place. Objects are passed by reference in JS/TS automatically, but primitive values are not. Ensure state updates are done on the object properties.

Error Handling: The PHP code uses InternalErrorSilent. Ensure the TS code wraps the main logic in a try/catch block and returns the specific JSON error format expected by the client.