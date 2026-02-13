import { Command, CommandRunner } from 'nest-commander';
import { CommandBus } from '@nestjs/cqrs';
import { RegisterUserCommand } from '../authentication/domain/command/user/register-user.command';
import * as fs from 'fs';
import * as path from 'path';

@Command({
  name: 'import-customers',
  description: 'import customers from fusers.csv',
  options: { isDefault: true },
})
export class ImportCustomersCommand extends CommandRunner {
  constructor(private readonly commandBus: CommandBus) {
    super();
  }

  async run(): Promise<void> {
    const csvPath = path.join(__dirname, '..', 'data', 'fusers.csv');
    const content = fs.readFileSync(csvPath, 'utf-8');
    const rows = this.parseCsv(content);

    console.log(`Found ${rows.length} users to import`);

    for (const row of rows) {
      const id = row['id'];
      const fullName = row['name'];

      if (!id || !fullName) continue;

      await this.commandBus.execute(new RegisterUserCommand(id, fullName));
    }

    console.log(`Import complete: ${rows.length} users processed`);
  }

  private parseCsv(content: string): Record<string, string>[] {
    const lines = this.splitCsvLines(content);
    if (lines.length < 2) return [];

    const headers = this.parseCsvLine(lines[0]);
    const results: Record<string, string>[] = [];

    for (let i = 1; i < lines.length; i++) {
      const line = lines[i].trim();
      if (!line) continue;

      const values = this.parseCsvLine(line);
      const row: Record<string, string> = {};
      for (let j = 0; j < headers.length; j++) {
        row[headers[j]] = values[j] || '';
      }
      results.push(row);
    }

    return results;
  }

  private splitCsvLines(content: string): string[] {
    const lines: string[] = [];
    let current = '';
    let inQuotes = false;

    for (let i = 0; i < content.length; i++) {
      const char = content[i];
      if (char === '"') {
        inQuotes = !inQuotes;
        current += char;
      } else if ((char === '\n' || char === '\r') && !inQuotes) {
        if (char === '\r' && content[i + 1] === '\n') i++;
        lines.push(current);
        current = '';
      } else {
        current += char;
      }
    }
    if (current.trim()) lines.push(current);

    return lines;
  }

  private parseCsvLine(line: string): string[] {
    const values: string[] = [];
    let current = '';
    let inQuotes = false;

    for (let i = 0; i < line.length; i++) {
      const char = line[i];
      if (char === '"') {
        if (inQuotes && line[i + 1] === '"') {
          current += '"';
          i++;
        } else {
          inQuotes = !inQuotes;
        }
      } else if (char === ',' && !inQuotes) {
        values.push(current);
        current = '';
      } else {
        current += char;
      }
    }
    values.push(current);

    return values;
  }
}
