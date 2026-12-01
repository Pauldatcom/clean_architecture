/**
 * Singleton : garantit une instance unique de connexion BD.
 *
 * Le constructeur est privé pour empêcher `new DatabaseConnection(...)`.
 * L'accès se fait via DatabaseConnection.getInstance().
 */

interface QueryResult {
    rows: Record<string, unknown>[];
    affectedRows: number;
}

export class DatabaseConnection {
    private static instance: DatabaseConnection | null = null;

    private dsn: string;
    private user: string;
    private connectedAt: Date;

    private constructor(dsn: string, user: string, pass: string) {
        // Simule l'ouverture d'une connexion (ex: mysql2.createConnection).
        // En prod : this.connection = await mysql.createConnection({ ... });
        this.dsn = dsn;
        this.user = user;
        this.connectedAt = new Date();
        console.log(`[DB] Connected to ${dsn} as ${user} at ${this.connectedAt.toISOString()}`);
    }

    static getInstance(dsn: string, user: string, pass: string): DatabaseConnection {
        if (DatabaseConnection.instance === null) {
            DatabaseConnection.instance = new DatabaseConnection(dsn, user, pass);
        }
        return DatabaseConnection.instance;
    }

    query(sql: string): QueryResult {
        console.log(`[DB] Query: ${sql}`);
        // En prod : const [rows] = await this.connection.query(sql); return rows;
        return { rows: [], affectedRows: 0 };
    }

    execute(sql: string, params: unknown[] = []): QueryResult {
        console.log(`[DB] Execute: ${sql} | params=${JSON.stringify(params)}`);
        return { rows: [], affectedRows: 0 };
    }

    getDsn(): string {
        return this.dsn;
    }
}

// Exemple d'utilisation 
const db = DatabaseConnection.getInstance(
    'mysql://localhost:3306/testdb',
    'root',
    ''
);

db.execute('SELECT * FROM users WHERE active = ?', [1]);

// Vérifie que l'instance est unique
const db2 = DatabaseConnection.getInstance('mysql://localhost:3306/testdb', 'root', '');
console.log('Same instance?', db === db2); // true