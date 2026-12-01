/**
 * Injection de dépendances : la connexion est injectée, pas créée
 * à l'intérieur de la classe qui l'utilise. Permet :
 *   - de remplacer l'implémentation (MySQL, PostgreSQL, mock…)
 *   - de tester facilement (mock injection)
 *   - de garder une seule instance réelle (gérée par le container / appelant)
 */

//  Interface (contrat) 
interface IDatabaseConnection {
    query(sql: string): QueryResult;
    execute(sql: string, params?: unknown[]): QueryResult;
}

interface QueryResult {
    rows: Record<string, unknown>[];
    affectedRows: number;
}

//  Implémentation concrète (MySQL) 
class MySQLConnection implements IDatabaseConnection {
    private dsn: string;
    private connectedAt: Date;

    constructor(dsn: string, user: string, pass: string) {
        this.dsn = dsn;
        this.connectedAt = new Date();
        console.log(`[MySQL] Connected to ${dsn} as ${user} at ${this.connectedAt.toISOString()}`);
    }

    query(sql: string): QueryResult {
        console.log(`[MySQL] Query: ${sql}`);
        return { rows: [], affectedRows: 0 };
    }

    execute(sql: string, params: unknown[] = []): QueryResult {
        console.log(`[MySQL] Execute: ${sql} | params=${JSON.stringify(params)}`);
        return { rows: [], affectedRows: 0 };
    }
}

//  Service qui consomme la connexion (injection) 
class UserService {
    constructor(private db: IDatabaseConnection) {}

    findActiveUsers(): QueryResult {
        return this.db.execute('SELECT * FROM users WHERE active = ?', [1]);
    }

    findById(id: number): QueryResult {
        return this.db.execute('SELECT * FROM users WHERE id = ?', [id]);
    }
}

//  Mock pour les tests 
class MockDatabase implements IDatabaseConnection {
    query(sql: string): QueryResult {
        return { rows: [{ id: 1, name: 'Alice', active: 1 }], affectedRows: 0 };
    }
    execute(sql: string, params: unknown[] = []): QueryResult {
        return { rows: [{ id: 1, name: 'Alice', active: 1 }], affectedRows: 0 };
    }
}

//  Exemple d'utilisation 

// 1. Production : on crée une seule connexion, injectée partout
const connection: IDatabaseConnection = new MySQLConnection(
    'mysql://localhost:3306/testdb',
    'root',
    ''
);
const userService = new UserService(connection);
const activeUsers = userService.findActiveUsers();
console.log('Active users:', activeUsers);

// 2. Test : on injecte un mock — aucune vraie BD nécessaire
const mockDb = new MockDatabase();
const userServiceForTest = new UserService(mockDb);
const testResult = userServiceForTest.findById(1);
console.log('Test result:', testResult);