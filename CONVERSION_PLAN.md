# TypeScript Conversion Plan: PHP Casino Game System

## Overview

This document outlines a comprehensive plan to convert the PHP-based casino game system to TypeScript. The conversion follows a structured approach starting with foundational models and progressing to game logic.

## Project Structure & Organization

### 1. Directory Structure
```
src/
├── models/
│   ├── interfaces/
│   ├── types/
│   ├── implementations/
│   └── index.ts
├── games/
│   ├── base/
│   ├── implementations/
│   └── index.ts
├── utils/
│   ├── reel/
│   ├── log/
│   └── index.ts
└── index.ts
```

## Phase 1: Core Models Conversion (Models Directory)

### 1.1 Interface Definition Strategy

**Step 1: Define Core Interfaces**

Create base interfaces for all model types before implementing classes:

```typescript
// src/models/types/index.ts
export interface IModel {
  id: string | number;
}

export interface IUser extends IModel {
  balance: number;
  shop_id: number;
  count_balance: number;
  address: number;
  session: string;
  is_blocked: boolean;
  status: string;
  remember_token?: string;
  last_bid?: string;
  shop: IShop;
}

export interface IGame extends IModel {
  name: string;
  shop_id: number;
  stat_in: number;
  stat_out: number;
  bids: number;
  denomination: number;
  slotViewState: string;
  bet: string;
  jp_config: Record<string, any>;
  rezerv: number;
  view: boolean;
  advanced: string;
  lines_percent_config_spin: string;
  lines_percent_config_spin_bonus: string;
  lines_percent_config_bonus: string;
  lines_percent_config_bonus_bonus: string;
}

export interface IShop extends IModel {
  max_win: number;
  percent: number;
  is_blocked: boolean;
  currency: string;
}

export interface IJPG extends IModel {
  shop_id: number;
  balance: number;
  percent: number;
  user_id?: number;
  start_balance: number;
}

// Continue for other model types...
```

**Step 2: Implement Model Classes**

**Priority Order:**
1. User.ts
2. Shop.ts
3. JPG.ts
4. GameBank.ts
5. GameLog.ts
6. Session.ts
7. StatGame.ts
8. UserStatus.ts
9. Banker.ts (static class)
10. Game.ts (most complex)

### 1.2 Specific Implementation Strategy

#### User Model (User.php)

**Conversion Steps:**
1. Replace constructor logic with TypeScript class constructor
2. Convert ArrayAccess methods to index signature support
3. Implement change tracking without magic methods
4. Add proper TypeScript typing

```typescript
// src/models/implementations/User.ts
import { IUser } from '../types';

export class User implements IUser {
  private originalData: Partial<IUser>;
  private changedData: Partial<IUser> = {};
  private isModified = false;
  
  id: string;
  balance: number;
  shop_id: number;
  count_balance: number;
  address: number;
  session: string;
  is_blocked: boolean;
  status: string;
  remember_token?: string;
  last_bid?: string;
  shop: IShop;

  constructor(data: Partial<IUser> = {}) {
    this.originalData = { ...data };
    this.id = data.id || '0';
    this.balance = data.balance || 0;
    this.shop_id = data.shop_id || 0;
    // ... continue for all properties
  }

  // Implement index signature for backward compatibility
  [key: string]: any;
  
  offsetExists(offset: string): boolean {
    return offset in this || this.getJpPropertyNames().includes(offset);
  }
  
  // ... other methods
}
```

#### Game Model (Game.php)

**Conversion Challenges:**
1. Static values array - convert to static getter methods
2. ArrayAccess implementation
3. Complex configuration parsing
4. Integration with game logic

```typescript
// src/models/implementations/Game.ts
import { IGame } from '../types';

export class Game implements IGame {
  // ... all properties with proper typing
  
  // Convert static $values to static getter
  static getValues(key: string): any[] {
    const values: Record<string, any[]> = {
      'jp_1_percent': ['1', '0.9', '0.8', /* ... */],
      // ... all other value arrays
    };
    return values[key] || [];
  }
  
  // Implement ArrayAccess through index signature
  [key: string]: any;
  
  get_values(key: string, addEmpty = false, addValue = false): Record<string, any> {
    // ... implementation
  }
  
  // ... other methods
}
```

### 1.3 ArrayAccess Pattern Replacement

**Issue:** PHP's ArrayAccess interface doesn't exist in TypeScript

**Solution:** Implement index signature pattern

```typescript
export class SomeModel implements IModel {
  [key: string]: any;  // Index signature for bracket notation access
  
  // Method to check if dynamic property exists
  offsetExists(offset: string): boolean {
    return offset in this || this.getDynamicPropertyNames().includes(offset);
  }
  
  offsetGet(offset: string): any {
    return (this as any)[offset] ?? null;
  }
  
  // ... etc
}
```

### 1.4 Change Tracking Pattern

**Convert PHP magic methods to explicit methods:**

```typescript
export class ChangeTrackable {
  private changedData: Record<string, any> = {};
  private isModified = false;
  
  setProperty(name: string, value: any): void {
    const oldValue = (this as any)[name];
    (this as any)[name] = value;
    
    if (oldValue !== value) {
      this.changedData[name] = value;
      this.isModified = true;
    }
  }
  
  increment(field: string, amount: number = 1): void {
    const oldValue = (this as any)[field] || 0;
    (this as any)[field] = oldValue + amount;
    this.changedData[field] = (this as any)[field];
    this.isModified = true;
  }
  
  hasChanges(): boolean {
    return this.isModified;
  }
  
  getChanges(): Record<string, any> {
    return this.changedData;
  }
}
```

### 1.5 Factory Pattern Implementation

**ModelFactory.ts Conversion:**

```typescript
// src/models/ModelFactory.ts
import { User } from './implementations/User';
import { Game } from './implementations/Game';
import { Shop } from './implementations/Shop';
import { IJPG, IUser, IGame, IShop } from './types';

export class ModelFactory {
  static createUser(data: Partial<IUser>): User {
    return new User(data);
  }
  
  static createGame(data: Partial<IGame>): Game {
    return new Game(data);
  }
  
  static createShop(data: Partial<IShop>): Shop {
    return new Shop(data);
  }
  
  // ... batch creation methods
  static createUsers(users: Partial<IUser>[]): User[] {
    return users.map(user => this.createUser(user));
  }
  
  // Utility methods for data transformation
  static sanitizeArray<T extends Record<string, any>>(data: T, allowedKeys: string[]): Partial<T> {
    const sanitized: Partial<T> = {};
    allowedKeys.forEach(key => {
      if (key in data) {
        (sanitized as any)[key] = data[key];
      }
    });
    return sanitized;
  }
  
  static snakeToCamel(data: Record<string, any>): Record<string, any> {
    const result: Record<string, any> = {};
    Object.entries(data).forEach(([key, value]) => {
      const camelKey = key.replace(/_([a-z])/g, (_, letter) => letter.toUpperCase());
      result[camelKey] = value;
    });
    return result;
  }
  
  static camelToSnake(data: Record<string, any>): Record<string, any> {
    const result: Record<string, any> = {};
    Object.entries(data).forEach(([key, value]) => {
      const snakeKey = key.replace(/[A-Z]/g, letter => `_${letter.toLowerCase()}`);
      result[snakeKey] = value;
    });
    return result;
  }
}
```

## Phase 2: Utility Classes

### 2.1 Log Class (Log.php)

**Simple conversion - maintain same API:**

```typescript
// src/utils/log/Log.ts
export enum LogLevel {
  INFO = 'INFO',
  ERROR = 'ERROR',
  WARNING = 'WARNING',
  DEBUG = 'DEBUG'
}

export class Log {
  static info(message: string, context: Record<string, any> = {}): void {
    this.write(LogLevel.INFO, message, context);
  }
  
  static error(message: string, context: Record<string, any> = {}): void {
    this.write(LogLevel.ERROR, message, context);
  }
  
  static warning(message: string, context: Record<string, any> = {}): void {
    this.write(LogLevel.WARNING, message, context);
  }
  
  static debug(message: string, context: Record<string, any> = {}): void {
    this.write(LogLevel.DEBUG, message, context);
  }
  
  private static write(level: LogLevel, message: string, context: Record<string, any> = {}): void {
    // Convert arrays/objects to string for readability
    const formattedMessage = typeof message === 'string' ? message : JSON.stringify(message);
    
    // Append context if provided
    const contextString = Object.keys(context).length > 0 ? ` ${JSON.stringify(context)}` : '';
    
    // Format: [Timestamp] [LEVEL] Message
    const output = `[${new Date().toISOString()}] [${level}] ${formattedMessage}${contextString}`;
    
    // Write to console.error so it shows in logs but doesn't corrupt JSON responses
    console.error(output);
  }
  
  // Static method for dynamic log levels
  static log(level: string, message: string, context: Record<string, any> = {}): void {
    const upperLevel = level.toUpperCase() as LogLevel;
    this.write(upperLevel, message, context);
  }
}
```

### 2.2 GameReel Class (GameReel.php)

**Conversion to TypeScript with enhanced typing:**

```typescript
// src/utils/reel/GameReel.ts
export interface ReelStrip {
  [key: string]: string[];
}

export class GameReel {
  public reelsStrip: ReelStrip = {
    reelStrip1: [],
    reelStrip2: [],
    reelStrip3: [],
    reelStrip4: [],
    reelStrip5: [],
    reelStrip6: []
  };
  
  public reelsStripBonus: ReelStrip = {
    reelStripBonus1: [],
    reelStripBonus2: [],
    reelStripBonus3: [],
    reelStripBonus4: [],
    reelStripBonus5: [],
    reelStripBonus6: []
  };
  
  constructor(reelData: string[]) {
    this.parseReelData(reelData);
  }
  
  private parseReelData(reelData: string[]): void {
    reelData.forEach(str => {
      const parts = str.split('=');
      if (parts.length !== 2) return;
      
      const [key, valueString] = parts;
      const values = valueString.split(',').map(v => v.trim()).filter(v => v.length > 0);
      
      if (key in this.reelsStrip) {
        this.reelsStrip[key] = values;
      }
      
      if (key in this.reelsStripBonus) {
        this.reelsStripBonus[key] = values;
      }
    });
  }
  
  // Utility methods
  getReelStrip(reelName: string): string[] {
    return this.reelsStrip[reelName] || [];
  }
  
  getBonusReelStrip(reelName: string): string[] {
    return this.reelsStripBonus[reelName] || [];
  }
  
  // ... other utility methods
}
```

## Phase 3: BaseSlotSettings Conversion (BaseSlotSettings.php)

### 3.1 Major Conversion Strategy

**BaseSlotSettings** is the most complex class requiring careful TypeScript conversion:

#### 3.1.1 Interface Separation

Break the monolithic class into focused interfaces:

```typescript
// src/games/base/types.ts
export interface IGameSettings {
  user: Partial<IUser>;
  game: Partial<IGame>;
  shop: Partial<IShop>;
  jpgs: Partial<IJPG>[];
  gameData: Record<string, any>;
  gameDataStatic: Record<string, any>;
  bank: number;
  jackpot: Record<string, any>;
  state: {
    goldsvetData: {
      denomination: string;
      symbol_game: string[];
      // ... other properties
    };
  };
  reelStrips: Record<string, string[]>;
  // ... other settings
}

export interface IBaseSlotSettings {
  // Game state properties
  slotBonus: boolean;
  isBonusStart: boolean;
  slotFreeMpl: number;
  slotWildMpl: number;
  
  // Game configuration
  reelRows: number;
  scatterSymbolId: string;
  
  // Current game data
  Balance: number;
  CurrentDenomination: number;
  slotCurrency: string;
  Bank: number;
  Percent: number;
  
  // Model references
  user: IUser | null;
  game: IGame | null;
  shop: IShop | null;
  jpgs: IJPG[];
  
  // Core game methods
  isActive(): boolean;
  GetBalance(): number;
  SetBalance(sum: number, slotEvent?: string): IUser | null;
  GetBank(slotState?: string): number;
  SetBank(slotState: string, sum: number, slotEvent?: string): IGame | null;
  // ... other methods
}
```

#### 3.1.2 Abstract Base Class Implementation

```typescript
// src/games/base/BaseSlotSettings.ts
import { Log } from '../../utils/log/Log';
import { User } from '../../models/implementations/User';
import { Game } from '../../models/implementations/Game';
import { Shop } from '../../models/implementations/Shop';
import { JPG } from '../../models/implementations/JPG';
import { GameReel } from '../../utils/reel/GameReel';
import { IGameSettings, IBaseSlotSettings } from './types';

export abstract class BaseSlotSettings implements IBaseSlotSettings {
  // Game state properties
  slotBonus: boolean | null = null;
  isBonusStart: boolean | null = null;
  slotFreeMpl = 1;
  slotWildMpl = 1;
  
  // Game configuration
  reelRows = 3;
  scatterSymbolId = '0';
  
  // Reel strips
  reelStrip1?: string[];
  reelStrip2?: string[];
  reelStrip3?: string[];
  reelStrip4?: string[];
  reelStrip5?: string[];
  reelStrip6?: string[];
  reelStripBonus1?: string[];
  reelStripBonus2?: string[];
  reelStripBonus3?: string[];
  reelStripBonus4?: string[];
  reelStripBonus5?: string[];
  reelStripBonus6?: string[];
  
  // Current game data
  Balance: number | null = null;
  CurrentDenomination = 1.0;
  slotCurrency = 'USD';
  Bank: number | null = null;
  Percent: number | null = null;
  
  // Game state tracking
  AllBet = 0;
  MaxWin = 0;
  slotJackPercent: number[] = [];
  slotJackpot: number[] = [];
  
  // Configuration
  Denominations: number[] = [];
  
  // Model references
  user: User | null = null;
  game: Game | null = null;
  shop: Shop | null = null;
  jpgs: JPG[] = [];
  
  // Key-value data storage
  gameData: Record<string, any> = {};
  gameDataStatic: Record<string, any> = {};
  
  // Logging
  logReport: any[] = [];
  errorLogReport: any[] = [];
  internalError: any[] = [];
  
  // User status constants
  protected readonly USER_STATUS_BANNED = 'banned';
  
  constructor(settings: IGameSettings) {
    this.initializeFromSettings(settings);
  }
  
  private initializeFromSettings(settings: IGameSettings): void {
    // Convert model data to proper objects
    this.user = settings.user ? new User(settings.user) : null;
    this.game = settings.game ? new Game(settings.game) : null;
    this.shop = settings.shop ? new Shop(settings.shop) : null;
    
    // Convert JPGs array
    this.jpgs = (settings.jpgs || []).map(jpgData => new JPG(jpgData));
    
    // Initialize game data
    this.gameData = settings.gameData || {};
    this.gameDataStatic = settings.gameDataStatic || {};
    
    // Initialize other properties
    this.Balance = settings.bank || 0;
    this.slotCurrency = this.shop?.currency || 'USD';
    this.Percent = this.shop?.percent || 10;
    this.MaxWin = this.shop?.max_win || 50000;
    this.Bank = settings.bank || 1000;
    
    // Initialize reel strips
    this.initializeReelStrips(settings.reelStrips);
    
    // Initialize denominations
    this.initializeDenominations(settings.state?.goldsvetData?.denomination || '');
  }
  
  private initializeReelStrips(reelStrips: Record<string, string[]>): void {
    const reelStrings: string[] = [];
    
    Object.entries(reelStrips).forEach(([key, values]) => {
      if (Array.isArray(values)) {
        reelStrings.push(`${key}=${values.join(',')}`);
      }
    });
    
    const reel = new GameReel(reelStrings);
    
    // Assign reel strips to instance properties
    ['reelStrip1', 'reelStrip2', 'reelStrip3', 'reelStrip4', 'reelStrip5', 'reelStrip6']
      .forEach(reelName => {
        const reelData = reel.getReelStrip(reelName);
        if (reelData.length > 0) {
          (this as any)[reelName] = reelData;
        }
      });
  }
  
  private initializeDenominations(denominationStr: string): void {
    if (denominationStr) {
      this.Denominations = denominationStr.split(',').map(d => parseFloat(d.trim()));
    } else {
      this.Denominations = [1.0];
    }
    this.CurrentDenomination = this.Denominations[0] || 1.0;
  }
  
  // Abstract methods to be implemented by specific games
  protected abstract abstractSpin(): any;
  protected abstract abstractGetSymbolsOnReels(): any;
  
  // Implementation of IBaseSlotSettings interface methods
  isActive(): boolean {
    const gameView = this.game?.view ?? true;
    const shopBlocked = this.shop?.is_blocked ?? false;
    const userBlocked = this.user?.is_blocked ?? false;
    const userStatus = this.user?.status ?? '';
    
    if (this.game && this.shop && this.user && 
        (!gameView || shopBlocked || userBlocked || userStatus === this.USER_STATUS_BANNED)) {
      if (this.user) {
        this.user.remember_token = null;
      }
      return false;
    }
    
    return gameView && !shopBlocked && !userBlocked && userStatus !== this.USER_STATUS_BANNED;
  }
  
  GetBalance(): number {
    const userBalance = this.user?.balance || 0;
    this.Balance = userBalance / this.CurrentDenomination;
    return this.Balance;
  }
  
  SetBalance(sum: number, slotEvent = ''): User | null {
    if (this.GetBalance() + sum < 0) {
      throw new Error(`Balance error: ${sum}`);
    }
    
    const user = this.user;
    if (!user) return null;
    
    const adjustedSum = sum * this.CurrentDenomination;
    
    // Handle bet events
    if (adjustedSum < 0 && slotEvent === 'bet') {
      this.handleBetBalanceUpdate(Math.abs(adjustedSum));
    }
    
    // Update balance
    const newBalance = user.balance + adjustedSum;
    user.balance = this.formatFloat(newBalance);
    
    return user;
  }
  
  private handleBetBalanceUpdate(betAmount: number): void {
    const userCountBalance = this.user?.count_balance || 0;
    const userAddress = this.user?.address || 0;
    
    // Simplified bet logic - adapt from PHP as needed
    if (userCountBalance === 0 && userAddress === 0) {
      // Handle no balance case
    } else if (userCountBalance > 0 && userCountBalance < betAmount) {
      // Handle partial balance case
    }
    
    // Update count_balance
    if (this.user) {
      const newCountBalance = Math.max(0, userCountBalance - betAmount);
      this.user.count_balance = this.formatFloat(newCountBalance);
    }
  }
  
  protected formatFloat(num: number): number {
    const strParts = num.toString().split('.');
    if (strParts.length === 1) return num;
    
    const decimalLength = strParts[1].length;
    if (decimalLength > 4) {
      return Math.round(num * 100) / 100;
    } else if (decimalLength > 2) {
      return Math.floor(num * 100) / 100;
    }
    return num;
  }
  
  // Additional methods to be implemented...
  GetBank(slotState = ''): number {
    // Implementation for getting bank amount
    return (this.Bank || 0) / this.CurrentDenomination;
  }
  
  SetBank(slotState: string, sum: number, slotEvent = ''): Game | null {
    // Implementation for setting bank amount
    const game = this.game;
    if (!game) return null;
    
    // Add bank update logic here
    return game;
  }
  
  // Game data management methods
  SetGameData(key: string, value: any): void {
    const timeLife = 86400; // 24 hours
    this.gameData[key] = {
      timelife: Date.now() + (timeLife * 1000),
      payload: value
    };
  }
  
  GetGameData(key: string): any {
    const data = this.gameData[key];
    if (!data) return null;
    
    // Check if data is expired
    if (data.timelife <= Date.now()) {
      delete this.gameData[key];
      return null;
    }
    
    return data.payload;
  }
  
  HasGameData(key: string): boolean {
    return this.GetGameData(key) !== null;
  }
  
  // Static data management
  SetGameDataStatic(key: string, value: any): void {
    const timeLife = 86400; // 24 hours
    this.gameDataStatic[key] = {
      timelife: Date.now() + (timeLife * 1000),
      payload: value
    };
  }
  
  GetGameDataStatic(key: string): any {
    const data = this.gameDataStatic[key];
    if (!data) return 0;
    
    // Check if data is expired
    if (data.timelife <= Date.now()) {
      delete this.gameDataStatic[key];
      return 0;
    }
    
    return data.payload;
  }
  
  HasGameDataStatic(key: string): boolean {
    return this.GetGameDataStatic(key) !== 0;
  }
}
```

## Phase 4: Game Implementations

### 4.1 Game Extension Strategy

**Individual Game Classes Pattern:**

```typescript
// src/games/implementations/GameName.ts
import { BaseSlotSettings } from '../base/BaseSlotSettings';

export class GameName extends BaseSlotSettings {
  // Game-specific properties
  private gameSpecificProperty: any;
  
  constructor(settings: IGameSettings) {
    super(settings);
    this.initializeGameSpecificSettings();
  }
  
  private initializeGameSpecificSettings(): void {
    // Game-specific initialization
  }
  
  // Implement abstract methods
  protected abstractSpin(): any {
    // Game-specific spin logic
    return {
      // Return spin result
    };
  }
  
  protected abstractGetSymbolsOnReels(): any {
    // Game-specific reel symbols logic
    return {
      // Return symbols
    };
  }
  
  // Game-specific methods
  public gameSpecificMethod(): void {
    // Implementation
  }
}
```

### 4.2 Integration with Models

**Ensure proper integration between games and models:**

```typescript
// src/games/base/GameManager.ts
import { User } from '../../models/implementations/User';
import { Game as GameModel } from '../../models/implementations/Game';
import { BaseSlotSettings } from './BaseSlotSettings';

export class GameManager {
  private gameInstance: BaseSlotSettings | null = null;
  
  createGameInstance(settings: IGameSettings): BaseSlotSettings {
    // Factory pattern to create appropriate game instance
    const gameModel = new GameModel(settings.game);
    
    switch (gameModel.name) {
      case 'GameName1':
        return new GameName1(settings);
      case 'GameName2':
        return new GameName2(settings);
      default:
        throw new Error(`Unknown game: ${gameModel.name}`);
    }
  }
  
  processGameAction(action: string, params: any): any {
    if (!this.gameInstance) {
      throw new Error('Game not initialized');
    }
    
    switch (action) {
      case 'spin':
        return this.gameInstance.abstractSpin();
      case 'getBalance':
        return this.gameInstance.GetBalance();
      // ... other actions
      default:
        throw new Error(`Unknown action: ${action}`);
    }
  }
}
```

## Phase 5: Testing Strategy

### 5.1 Model Testing

**Unit tests for model conversion:**

```typescript
// src/models/__tests__/User.test.ts
import { User } from '../implementations/User';
import { ModelFactory } from '../ModelFactory';

describe('User Model', () => {
  test('should create user from data', () => {
    const userData = {
      id: '123',
      balance: 500.50,
      shop_id: 1,
      // ... other properties
    };
    
    const user = new User(userData);
    expect(user.id).toBe('123');
    expect(user.balance).toBe(500.50);
  });
  
  test('should track changes', () => {
    const user = new User({ id: '123', balance: 100 });
    user.increment('balance', 50);
    
    expect(user.hasChanges()).toBe(true);
    expect(user.getChanges()).toEqual({ balance: 150 });
  });
  
  test('should support index access', () => {
    const user = new User({ id: '123', balance: 100 });
    expect(user['balance']).toBe(100);
    expect(user.offsetExists('balance')).toBe(true);
  });
});
```

### 5.2 Game Logic Testing

**Integration tests for game functionality:**

```typescript
// src/games/__tests__/GameName.test.ts
import { GameName } from '../implementations/GameName';

describe('GameName', () => {
  let game: GameName;
  
  beforeEach(() => {
    const settings = createMockGameSettings();
    game = new GameName(settings);
  });
  
  test('should initialize correctly', () => {
    expect(game.isActive()).toBe(true);
    expect(game.GetBalance()).toBeGreaterThanOrEqual(0);
  });
  
  test('should process spin correctly', () => {
    const result = game.abstractSpin();
    expect(result).toHaveProperty('symbols');
    expect(result).toHaveProperty('win');
  });
});
```

## Phase 6: Migration Timeline

- Set up TypeScript project structure
- Define all interfaces and types
- Convert ModelFactory and simple models (User, Shop, JPG)

- Convert complex models (Game, GameBank, GameLog)
- Implement change tracking patterns
- Add comprehensive testing

- Convert Log and GameReel classes
- Implement utility functions

- Convert BaseSlotSettings class
- Break into focused interfaces
- Implement abstract base class

AGENT: STOP HERE FOR REVIEW

- Convert individual game classes
- Ensure model integration
- Add game-specific tests

- End-to-end testing
- Performance optimization
- Documentation completion

## Key Technical Decisions

### 1. Type Safety Strategy
- Use strict TypeScript configuration
- Implement comprehensive interfaces
- Add runtime type checking where needed

### 2. Backward Compatibility
- Implement index signatures for array-like access
- Maintain method signatures from PHP
- Provide adapter patterns where needed

### 3. Error Handling
- Convert PHP exceptions to TypeScript errors
- Implement proper logging
- Add comprehensive error boundaries

### 4. Performance Considerations
- Use efficient data structures
- Minimize object creation
- Implement caching strategies where appropriate

### 5. Testing Approach
- Unit tests for all models
- Integration tests for game logic
- End-to-end tests for complete workflows

This plan provides a structured approach to converting the complex PHP casino game system to TypeScript while maintaining functionality and improving type safety.

*** SUPLIMENTAL DATA ***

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