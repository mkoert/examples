import { Module } from '@nestjs/common';
import { ConfigModule, ConfigService } from '@nestjs/config';
import { CqrsModule } from '@nestjs/cqrs';
import { TypeOrmModule } from '@nestjs/typeorm';
import { AppController } from './app.controller';
import { AppService } from './app.service';
import { UserWasRegisteredHandler } from './authentication/domain/event/user/user-was-registered-handler';
import { RegisterUserHandler } from './authentication/domain/command/user/register-user.handler';
import { ImportCustomersCommand } from './cli/import-customers.command';
import { ListUsersCommand } from './cli/list-users.command';
import { GetAllUsersHandler } from './authentication/domain/query/user/get-all-users.handler';
import { User } from './authentication/domain/model/user/user.entity';

@Module({
  imports: [
    ConfigModule.forRoot({
      isGlobal: true,
      envFilePath: ['.env', '../../.env'],
    }),
    CqrsModule.forRoot(),
    TypeOrmModule.forFeature([User]),
    TypeOrmModule.forRootAsync({
      imports: [ConfigModule],
      inject: [ConfigService],
      useFactory: (config: ConfigService) => ({
        type: 'postgres',
        host: config.get<string>('DATABASE_HOST', 'database'),
        port: config.get<number>('DATABASE_PORT', 5432),
        username: config.get<string>('LEARNING_USER', 'learning-user'),
        password: config.get<string>('LEARNING_PASSWORD', 'learning-password'),
        database: config.get<string>('LEARNING_DB', 'learning'),
        entities: [],
        autoLoadEntities: true,
        synchronize: true,
      }),
    }),
  ],
  controllers: [AppController],
  providers: [
    RegisterUserHandler,
    UserWasRegisteredHandler,
    ImportCustomersCommand,
    ListUsersCommand,
    GetAllUsersHandler,
    AppService
  ],
})
export class AppModule { }
