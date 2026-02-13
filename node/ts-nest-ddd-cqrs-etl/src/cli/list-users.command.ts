import { Command, CommandRunner } from 'nest-commander';
import { QueryBus } from '@nestjs/cqrs';
import { GetAllUsersQuery } from '../authentication/domain/query/user/get-all-users.query';
import { User } from '../authentication/domain/model/user/user.entity';

@Command({
  name: 'list-users',
  description: 'list all users from the database',
})
export class ListUsersCommand extends CommandRunner {
  constructor(private readonly queryBus: QueryBus) {
    super();
  }

  async run(): Promise<void> {
    const users = await this.queryBus.execute<GetAllUsersQuery, User[]>(
      new GetAllUsersQuery(),
    );

    console.log(`Found ${users.length} users:\n`);
    for (const user of users) {
      console.log(`  ${user.firstName} ${user.lastName} (active: ${user.isActive})`);
    }
  }
}
